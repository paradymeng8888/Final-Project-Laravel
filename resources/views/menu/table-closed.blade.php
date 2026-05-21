@extends('layouts.guest')

@section('title', $store->name . ' — Table ' . $table->number)

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center px-6 py-16"
     style="--brand: {{ $store->brand_color ?? '#f59e0b' }}; background: linear-gradient(to bottom, color-mix(in srgb, var(--brand) 8%, white), white)">
<style>
    .bg-brand   { background-color: var(--brand) !important; }
    .text-brand { color: var(--brand) !important; }
    .bg-brand-light { background-color: color-mix(in srgb, var(--brand) 15%, white) !important; }
</style>

    {{-- Animated icon --}}
    <div class="relative mb-8">
        <div class="bg-brand-light flex h-24 w-24 items-center justify-center rounded-3xl shadow-inner">
            <svg class="text-brand h-12 w-12 opacity-70" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15"/>
            </svg>
        </div>
        {{-- Pulse ring --}}
        <div class="absolute inset-0 rounded-3xl opacity-20 animate-ping" style="background-color: var(--brand)"></div>
    </div>

    {{-- Store branding --}}
    <div class="mb-1 flex items-center gap-2">
        @if ($store->logo)
            <img src="{{ Storage::url($store->logo) }}" alt="{{ $store->name }}"
                 class="h-7 w-7 rounded-lg object-cover shadow-sm">
        @else
            <div class="bg-brand flex h-7 w-7 items-center justify-center rounded-lg shadow-sm">
                <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-8-6h16"/>
                </svg>
            </div>
        @endif
        <span class="text-sm font-bold text-gray-700">{{ $store->name }}</span>
    </div>

    {{-- Table badge --}}
    <div class="mb-8 inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-4 py-1.5">
        <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"/>
        </svg>
        <span class="text-xs font-semibold text-gray-500">Table {{ $table->number }}</span>
    </div>

    {{-- Message --}}
    <h1 class="mb-3 text-center text-2xl font-extrabold tracking-tight text-gray-900">
        Your table isn't open yet
    </h1>
    <p class="mb-10 max-w-xs text-center text-sm leading-relaxed text-gray-500">
        Please ask your server to seat you and open this table. Once they do, scan again to browse the menu and order.
    </p>

    {{-- Steps --}}
    <div class="mb-10 w-full max-w-xs space-y-3">
        @foreach ([
            ['icon' => 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z', 'step' => '1', 'label' => 'Find your server'],
            ['icon' => 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z', 'step' => '2', 'label' => 'Ask them to open Table ' . $table->number],
            ['icon' => 'M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z', 'step' => '3', 'label' => 'Scan the QR again to order'],
        ] as $s)
        <div class="flex items-center gap-3 rounded-2xl bg-white px-4 py-3 shadow-sm ring-1 ring-gray-100">
            <div class="bg-brand flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-bold text-white shadow-sm">
                {{ $s['step'] }}
            </div>
            <p class="text-sm font-medium text-gray-700">{{ $s['label'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Refresh button --}}
    <button
        onclick="window.location.reload()"
        class="bg-brand flex items-center gap-2 rounded-2xl px-6 py-3 text-sm font-bold text-white shadow-md active:scale-95 transition-all hover:opacity-90"
    >
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
        </svg>
        Tap to refresh
    </button>

    <p class="mt-6 text-xs text-gray-400">Auto-refreshes in <span id="countdown">30</span>s</p>
</div>

@push('scripts')
<script>
    let secs = 30;
    const el = document.getElementById('countdown');
    const timer = setInterval(() => {
        secs--;
        if (el) el.textContent = secs;
        if (secs <= 0) { clearInterval(timer); window.location.reload(); }
    }, 1000);
</script>
@endpush
@endsection
