<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    @php
        $latPath = 'data.' . $getLatField();
        $lngPath = 'data.' . $getLngField();
    @endphp

    <div
        x-data="{
            _map: null,
            _marker: null,
            _ring: null,
            lat: null,
            lng: null,

            get coordsLabel() {
                return (this.lat && this.lng)
                    ? parseFloat(this.lat).toFixed(6) + ', ' + parseFloat(this.lng).toFixed(6) + '  —  drag pin or click to move'
                    : 'Click the map to pin your restaurant location';
            },

            init() {
                this.lat = $wire.get(@js($latPath)) || null;
                this.lng = $wire.get(@js($lngPath)) || null;
                this.$nextTick(() => this._loadLeaflet(() => this._initMap()));
            },

            destroy() {
                if (this._map) {
                    try { this._map.remove(); } catch(e) {}
                    this._map = null;
                    this._marker = null;
                    this._ring = null;
                }
            },

            _loadLeaflet(cb) {
                if (window.L) { cb(); return; }
                if (!document.getElementById('leaflet-css')) {
                    const css = document.createElement('link');
                    css.id = 'leaflet-css';
                    css.rel = 'stylesheet';
                    css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                    document.head.appendChild(css);
                }
                const existing = document.getElementById('leaflet-js');
                if (!existing) {
                    const js = document.createElement('script');
                    js.id = 'leaflet-js';
                    js.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                    js.onload = cb;
                    js.onerror = () => console.error('Failed to load Leaflet');
                    document.head.appendChild(js);
                } else {
                    const wait = setInterval(() => { if (window.L) { clearInterval(wait); cb(); } }, 100);
                    setTimeout(() => clearInterval(wait), 10000);
                }
            },

            _initMap() {
                if (this._map) {
                    setTimeout(() => this._map.invalidateSize(), 100);
                    return;
                }
                const el = this.$refs.mapEl;
                if (!el) return;

                // Remove stale Leaflet container ID from previous instance
                if (el._leaflet_id) {
                    delete el._leaflet_id;
                }

                const hasCoords = this.lat && this.lng;
                const center = hasCoords ? [parseFloat(this.lat), parseFloat(this.lng)] : [11.5564, 104.9282];

                this._map = L.map(el, { preferCanvas: true }).setView(center, hasCoords ? 16 : 13);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors',
                }).addTo(this._map);

                if (hasCoords) {
                    this._addMarker(parseFloat(this.lat), parseFloat(this.lng));
                }

                this._map.on('click', e => this._pick(e.latlng.lat, e.latlng.lng));

                setTimeout(() => this._map && this._map.invalidateSize(), 400);
            },

            _addMarker(lat, lng) {
                if (this._marker) {
                    this._marker.setLatLng([lat, lng]);
                    this._ring && this._ring.setLatLng([lat, lng]);
                    return;
                }
                this._marker = L.circleMarker([lat, lng], {
                    radius: 10,
                    color: '#ef4444',
                    fillColor: '#ef4444',
                    fillOpacity: 0.9,
                    weight: 2,
                }).addTo(this._map);

                this._ring = L.circleMarker([lat, lng], {
                    radius: 18,
                    color: '#ef4444',
                    fillColor: 'transparent',
                    fillOpacity: 0,
                    weight: 2,
                    opacity: 0.4,
                }).addTo(this._map);
            },

            _pick(lat, lng) {
                this._addMarker(lat, lng);
                this._map.panTo([lat, lng]);
                this.lat = lat;
                this.lng = lng;
                this._setInput(@js($latPath), lat.toFixed(7));
                this._setInput(@js($lngPath), lng.toFixed(7));
            },

            _setInput(statePath, value) {
                const input = document.getElementById(statePath);
                if (input) {
                    const nativeSetter = Object.getOwnPropertyDescriptor(window.HTMLInputElement.prototype, 'value').set;
                    nativeSetter.call(input, value);
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                } else {
                    $wire.set(statePath, parseFloat(value));
                }
            },
        }"
        x-init="init()"
        wire:ignore
    >
        <div x-ref="mapEl" style="height:320px;width:100%;border-radius:10px;border:1px solid #374151;position:relative;z-index:0;background:#e5e7eb;"></div>

        <p style="margin-top:8px;font-size:12px;color:#6b7280;" x-text="coordsLabel"></p>
    </div>
</x-dynamic-component>
