@extends('layouts.guest')

@section('title', 'SabaayPOS — Smart Restaurant POS')

@section('content')
    {{-- Navigation --}}
    <header class="fixed inset-x-0 top-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-100">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-500">
                        <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-8-6h16"/>
                        </svg>
                    </div>
                    <span class="text-lg font-bold text-gray-900">SabaayPOS</span>
                </div>
                <nav class="hidden md:flex items-center gap-8">
                    <a href="#features" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">Features</a>
                    <a href="#how-it-works" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">How it works</a>
                </nav>
                <a href="/admin"
                   class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-amber-600 transition-colors">
                    Open Dashboard
                </a>
            </div>
        </div>
    </header>

    <main>
        {{-- Hero --}}
        <section class="relative pt-32 pb-24 px-6 lg:px-8 overflow-hidden">
            <div class="absolute inset-0 -z-10">
                <div class="absolute inset-x-0 top-0 h-[500px] bg-gradient-to-b from-amber-50 to-transparent"></div>
                <div class="absolute top-20 left-1/2 -translate-x-1/2 h-96 w-96 rounded-full bg-amber-200/40 blur-3xl"></div>
            </div>

            <div class="mx-auto max-w-3xl text-center">
                <div class="inline-flex items-center gap-2 rounded-full bg-amber-100 px-4 py-1.5 text-sm font-medium text-amber-700 mb-8">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                    Built for Cambodian restaurants
                </div>
                <h1 class="text-5xl font-bold tracking-tight text-gray-900 sm:text-6xl lg:text-7xl leading-tight">
                    The POS that
                    <span class="text-amber-500"> speaks your language</span>
                </h1>
                <p class="mt-6 text-lg text-gray-600 max-w-2xl mx-auto leading-relaxed">
                    SabaayPOS handles orders, kitchen tickets, payments in USD & KHR, QR menus, loyalty programs, and inventory — all from one clean admin panel.
                </p>
                <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="/admin"
                       class="w-full sm:w-auto rounded-xl bg-amber-500 px-8 py-4 text-base font-semibold text-white shadow-lg hover:bg-amber-600 transition-all hover:shadow-xl hover:-translate-y-0.5">
                        Go to Dashboard
                    </a>
                    <a href="#features"
                       class="w-full sm:w-auto rounded-xl border border-gray-200 bg-white px-8 py-4 text-base font-semibold text-gray-700 shadow-sm hover:bg-gray-50 transition-colors">
                        Explore Features
                    </a>
                </div>
            </div>

            {{-- Dashboard preview --}}
            <div class="mx-auto mt-16 max-w-5xl">
                <div class="rounded-2xl bg-white shadow-2xl ring-1 ring-gray-200 overflow-hidden">
                    <div class="flex items-center gap-1.5 px-4 py-3 border-b border-gray-100 bg-gray-50">
                        <div class="h-3 w-3 rounded-full bg-red-400"></div>
                        <div class="h-3 w-3 rounded-full bg-amber-400"></div>
                        <div class="h-3 w-3 rounded-full bg-green-400"></div>
                        <span class="ml-3 text-xs text-gray-400 font-mono">sabaaypos.com/admin</span>
                    </div>
                    <div class="grid grid-cols-4 divide-x divide-gray-100 text-center py-8 px-4 gap-0">
                        @php
                            $stats = [
                                ['label' => 'Active Stores', 'value' => \App\Models\Store::where('is_active', true)->count(), 'color' => 'text-amber-500'],
                                ['label' => 'Menu Items', 'value' => \App\Models\MenuItem::count(), 'color' => 'text-green-500'],
                                ['label' => 'Tables', 'value' => \App\Models\RestaurantTable::count(), 'color' => 'text-blue-500'],
                                ['label' => 'Loyalty Members', 'value' => \App\Models\LoyaltyAccount::count(), 'color' => 'text-purple-500'],
                            ];
                        @endphp
                        @foreach ($stats as $stat)
                            <div class="px-4">
                                <div class="text-3xl font-bold {{ $stat['color'] }}">{{ $stat['value'] }}</div>
                                <div class="mt-1 text-xs font-medium text-gray-500">{{ $stat['label'] }}</div>
                            </div>
                        @endforeach
                    </div>
                    <div class="bg-gray-50 px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @foreach (\App\Models\Store::with('owner')->where('is_active', true)->take(3)->get() as $store)
                            <div class="flex items-center gap-3 rounded-lg bg-white px-4 py-3 shadow-sm ring-1 ring-gray-100">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-100">
                                    <svg class="h-4 w-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-gray-900">{{ $store->name }}</p>
                                    <p class="truncate text-xs text-gray-500">{{ $store->city ?? 'Phnom Penh' }}</p>
                                </div>
                                <div class="ml-auto h-2 w-2 rounded-full bg-green-400 shrink-0"></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- Features --}}
        <section id="features" class="py-24 px-6 lg:px-8 bg-white">
            <div class="mx-auto max-w-7xl">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">Everything a restaurant needs</h2>
                    <p class="mt-4 text-lg text-gray-600">From the kitchen to the invoice, all in one place.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @php
                        $features = [
                            ['icon' => 'M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z', 'title' => 'QR Table Ordering', 'desc' => 'Customers scan a QR code at their table to browse the menu and place orders directly.', 'color' => 'bg-amber-50 text-amber-600'],
                            ['icon' => 'M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z', 'title' => 'Dual Currency', 'desc' => 'All transactions support both USD and KHR with automatic exchange rate conversion.', 'color' => 'bg-green-50 text-green-600'],
                            ['icon' => 'M15.362 5.214A8.252 8.252 0 0 1 12 21 8.25 8.25 0 0 1 6.038 7.047 8.287 8.287 0 0 0 9 9.601a8.983 8.983 0 0 1 3.361-6.867 8.21 8.21 0 0 0 3 2.48Z', 'title' => 'Kitchen Display', 'desc' => 'Tickets flow automatically to the right kitchen station — hot kitchen, bar, or desserts.', 'color' => 'bg-red-50 text-red-600'],
                            ['icon' => 'M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z', 'title' => 'Smart Discounts', 'desc' => 'Staff discounts, happy hour schedules, coupon codes, and loyalty point redemptions.', 'color' => 'bg-purple-50 text-purple-600'],
                            ['icon' => 'M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z', 'title' => 'Inventory Tracking', 'desc' => 'Monitor stock levels per store, set low-stock alerts, and log every transaction.', 'color' => 'bg-blue-50 text-blue-600'],
                            ['icon' => 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z', 'title' => 'Loyalty Program', 'desc' => 'Earn and redeem points by phone number — no app install required for customers.', 'color' => 'bg-pink-50 text-pink-600'],
                        ];
                    @endphp

                    @foreach ($features as $feature)
                        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md transition-shadow">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl {{ $feature['color'] }} mb-5">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $feature['icon'] }}"/>
                                </svg>
                            </div>
                            <h3 class="text-base font-semibold text-gray-900 mb-2">{{ $feature['title'] }}</h3>
                            <p class="text-sm text-gray-600 leading-relaxed">{{ $feature['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- How it works --}}
        <section id="how-it-works" class="py-24 px-6 lg:px-8 bg-gray-50">
            <div class="mx-auto max-w-5xl">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">How it works</h2>
                    <p class="mt-4 text-lg text-gray-600">From table to kitchen to payment in seconds.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @php
                        $steps = [
                            ['num' => '01', 'title' => 'Scan QR', 'desc' => 'Customer scans the table QR code with their phone camera.'],
                            ['num' => '02', 'title' => 'Browse & Order', 'desc' => 'Bilingual menu in English and Khmer. Add items to cart and submit.'],
                            ['num' => '03', 'title' => 'Kitchen Ticket', 'desc' => 'Order is routed to the right kitchen station instantly.'],
                            ['num' => '04', 'title' => 'Pay', 'desc' => 'Cashier generates invoice. Pay in USD or KHR — cash, card, or ABA Pay.'],
                        ];
                    @endphp
                    @foreach ($steps as $step)
                        <div class="relative text-center">
                            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-500 shadow-lg shadow-amber-200">
                                <span class="text-lg font-bold text-white">{{ $step['num'] }}</span>
                            </div>
                            <h3 class="text-sm font-bold text-gray-900 mb-2">{{ $step['title'] }}</h3>
                            <p class="text-sm text-gray-500 leading-relaxed">{{ $step['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- CTA --}}
        <section class="py-24 px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <div class="rounded-3xl bg-amber-500 px-10 py-16 shadow-2xl shadow-amber-200">
                    <h2 class="text-3xl font-bold text-white sm:text-4xl">Ready to get started?</h2>
                    <p class="mt-4 text-amber-100 text-lg">Open the admin panel to manage your stores, menus, and orders.</p>
                    <a href="/admin"
                       class="mt-8 inline-flex items-center gap-2 rounded-xl bg-white px-8 py-4 text-base font-bold text-amber-600 shadow-sm hover:bg-amber-50 transition-colors">
                        Open Dashboard
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-gray-100 bg-white py-8 px-6 lg:px-8">
        <div class="mx-auto max-w-7xl flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-gray-500">
            <div class="flex items-center gap-2">
                <div class="flex h-6 w-6 items-center justify-center rounded-md bg-amber-500">
                    <svg class="h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-8-6h16"/>
                    </svg>
                </div>
                <span class="font-semibold text-gray-700">SabaayPOS</span>
            </div>
            <p>Smart POS for Cambodian restaurants.</p>
        </div>
    </footer>
@endsection
