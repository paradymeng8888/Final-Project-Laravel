<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code — Table {{ $table->number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f3f4f6;
        }

        /* ── Paper sizes ── */
        @page { margin: 0; }

        .page {
            width: {{ $size === 'A5' ? '148mm' : '210mm' }};
            height: {{ $size === 'A5' ? '210mm' : '297mm' }};
            margin: 0 auto;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;

            @if ($bgType === 'color')
                background-color: {{ $bgColor }};
            @elseif ($bgType === 'image' && $bgImage)
                background-image: url('{{ $bgImage }}');
                background-size: cover;
                background-position: center;
            @elseif ($bgType === 'template')
                @if ($bgTemplate === 'dark')
                    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
                @elseif ($bgTemplate === 'restaurant')
                    background: linear-gradient(160deg, #f8f0e3 0%, #eadbc8 100%);
                @else {{-- minimal --}}
                    background: #ffffff;
                @endif
            @else
                background: #ffffff;
            @endif
        }

        /* ── Card ── */
        .card {
            width: {{ $size === 'A5' ? '110mm' : '150mm' }};
            background: #ffffff;
            border-radius: 16px;
            padding: {{ $size === 'A5' ? '20px' : '32px' }};
            text-align: center;
            box-shadow: 0 8px 40px rgba(0,0,0,0.15);
            position: relative;
        }

        @if ($bgType === 'template' && $bgTemplate === 'dark')
        .card { background: rgba(255,255,255,0.95); }
        @elseif ($bgType === 'template' && $bgTemplate === 'restaurant')
        .card { background: #fff8f0; border: 2px solid #d4a96a; }
        @elseif ($bgType === 'template' && $bgTemplate === 'minimal')
        .card { box-shadow: none; border: 2px solid #e5e7eb; }
        @endif

        /* ── Template: minimal top accent ── */
        @if ($bgType === 'template' && $bgTemplate === 'minimal')
        .card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, #f59e0b, #ef4444);
            border-radius: 16px 16px 0 0;
        }
        @endif

        /* ── Logo ── */
        .logo {
            max-height: {{ $size === 'A5' ? '40px' : '60px' }};
            max-width: 80%;
            margin: 0 auto {{ $size === 'A5' ? '10px' : '16px' }};
            display: block;
            object-fit: contain;
        }

        /* ── Store name ── */
        .store-name {
            font-size: {{ $size === 'A5' ? '13px' : '16px' }};
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #374151;
            margin-bottom: {{ $size === 'A5' ? '12px' : '20px' }};
        }

        @if ($bgType === 'template' && $bgTemplate === 'dark')
        .store-name { color: #1a1a2e; }
        @elseif ($bgType === 'template' && $bgTemplate === 'restaurant')
        .store-name { color: #7c4a03; }
        @endif

        /* ── QR code ── */
        .qr-wrapper {
            display: inline-block;
            padding: {{ $size === 'A5' ? '8px' : '12px' }};
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            margin-bottom: {{ $size === 'A5' ? '12px' : '20px' }};
        }

        .qr-wrapper img,
        .qr-wrapper svg {
            width: {{ $size === 'A5' ? '130px' : '180px' }};
            height: {{ $size === 'A5' ? '130px' : '180px' }};
            display: block;
        }

        /* ── Table number ── */
        .table-number {
            font-size: {{ $size === 'A5' ? '28px' : '40px' }};
            font-weight: 800;
            color: #111827;
            line-height: 1;
            margin-bottom: {{ $size === 'A5' ? '6px' : '10px' }};
        }

        /* ── Scan text ── */
        .scan-en {
            font-size: {{ $size === 'A5' ? '12px' : '15px' }};
            font-weight: 600;
            color: #6b7280;
            margin-bottom: 2px;
        }

        .scan-kh {
            font-size: {{ $size === 'A5' ? '11px' : '13px' }};
            color: #9ca3af;
        }

        /* ── Toolbar (screen only) ── */
        .toolbar {
            position: fixed;
            top: 16px;
            right: 16px;
            display: flex;
            gap: 8px;
            z-index: 999;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-print { background: #1d4ed8; color: #fff; }
        .btn-pdf   { background: #dc2626; color: #fff; }
        .btn-back  { background: #fff; color: #374151; border: 1px solid #d1d5db; }
        .btn-copy  { background: #fff; color: #374151; border: 1px solid #d1d5db; }

        @media print {
            body { background: none; }
            .toolbar { display: none !important; }
            .page {
                margin: 0;
                width: 100vw;
                height: 100vh;
            }
        }
    </style>
</head>
<body>

    {{-- Toolbar (hidden on print) --}}
    <div class="toolbar">
        <a href="{{ url()->previous() }}" class="btn btn-back">← Back</a>
        <button id="copy-link-btn" onclick="copyMenuLink('copy-link-btn')" class="btn btn-copy">🔗 Copy Link</button>
        <button onclick="window.print()" class="btn btn-print">🖨 Print</button>
        <a href="{{ route('qr.pdf', $table) . '?' . http_build_query(request()->query()) }}" class="btn btn-pdf">⬇ Download PDF</a>
    </div>

    <script>
        function copyMenuLink(btnId) {
            var url = '{{ $menuUrl }}';
            var btn = document.getElementById(btnId);
            var original = btn.innerHTML;

            function onCopied() {
                btn.innerHTML = '✓ Copied!';
                btn.style.color = '#16a34a';
                btn.style.borderColor = '#16a34a';
                setTimeout(function () {
                    btn.innerHTML = original;
                    btn.style.color = '';
                    btn.style.borderColor = '';
                }, 2000);
            }

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(url).then(onCopied);
            } else {
                var field = document.getElementById('url-field');
                field.style.display = 'inline-block';
                field.select();
                field.setSelectionRange(0, field.value.length);
                onCopied();
            }
        }
    </script>

    {{-- URL + Copy (hidden on print) --}}
    <div class="toolbar" style="justify-content:center;margin-top:0;padding:12px 24px;">
        <input id="url-field" type="text" value="{{ $menuUrl }}" readonly
               onclick="this.select()"
               style="font-size:11px;color:#64748b;font-family:monospace;background:#f8fafc;padding:4px 10px;border-radius:6px;border:1px solid #e2e8f0;max-width:340px;width:100%;outline:none;cursor:text;">
        <button id="copy-link-btn2" onclick="copyMenuLink('copy-link-btn2')" class="btn btn-copy" style="margin-left:8px;white-space:nowrap;">🔗 Copy Link</button>
    </div>

    {{-- Print card --}}
    <div class="page">
        <div class="card">

            @if ($logoDataUri)
                <img src="{{ $logoDataUri }}" class="logo" alt="{{ $store->name }} logo">
            @endif

            <div class="store-name">{{ $store->name }}</div>

            <div class="qr-wrapper">
                <img src="{{ $qrCode }}" alt="QR Code" width="{{ $size === 'A5' ? 130 : 180 }}" height="{{ $size === 'A5' ? 130 : 180 }}">
            </div>

            <div class="table-number">Table {{ $table->number }}</div>

            <div class="scan-en">Scan to order</div>
            <div class="scan-kh">ស្កែន ដើម្បីបញ្ជាទិញ</div>

        </div>
    </div>

</body>
</html>
