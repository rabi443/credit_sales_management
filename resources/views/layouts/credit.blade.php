<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Credit Manager') - Rabin Credit Management</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-100 text-slate-800 flex flex-col">

    @php
        $dashboardActive = request()->routeIs('credits.index');
        $customersActive = request()->routeIs('credits.customers.*');
        $newSaleActive = request()->routeIs('credits.sales.create');
        $temporarySalesActive = request()->routeIs('credits.temporary-sales.*');
        $purchaseActive = request()->routeIs('credits.purchases.*');
        $productsActive = request()->routeIs('credits.products.*');
        $categoriesActive = request()->routeIs('credits.categories.*');
        $dailyRecordsActive = request()->routeIs('credits.daily-records.*');

        $activeClass = 'bg-blue-600 text-white font-semibold';
        $normalClass = 'text-slate-200 hover:bg-slate-800 hover:text-white';
    @endphp

    {{-- NAVBAR --}}
    <header class="bg-slate-900 text-white shadow">

        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4">

            {{-- LOGO --}}
            <a href="{{ route('credits.index') }}"
               class="text-lg font-bold whitespace-nowrap">
                💳 Rabin Kirana Store
            </a>

            {{-- DESKTOP NAVIGATION --}}
            <nav class="hidden items-center gap-1 text-sm lg:flex">

                <a href="{{ route('credits.index') }}"
                   class="rounded-lg px-3 py-2 transition {{ $dashboardActive ? $activeClass : $normalClass }}">
                    Dashboard
                </a>

                <a href="{{ route('credits.index') }}"
                   class="rounded-lg px-3 py-2 transition {{ $customersActive ? $activeClass : $normalClass }}">
                    Customers
                </a>

                <a href="{{ route('credits.purchases.index') }}"
                   class="rounded-lg px-3 py-2 transition {{ $purchaseActive ? $activeClass : $normalClass }}">
                    🛒 Purchase
                </a>

                <a href="{{ route('credits.products.index') }}"
                   class="rounded-lg px-3 py-2 transition {{ $productsActive ? $activeClass : $normalClass }}">
                    Products
                </a>

                <a href="{{ route('credits.categories.index') }}"
                    class="rounded-lg px-3 py-2 transition {{ $categoriesActive ? $activeClass : $normalClass }}">
                    Categories
                </a>

                <a href="{{ route('credits.sales.create') }}"
                   class="rounded-lg px-3 py-2 transition {{ $newSaleActive ? $activeClass : $normalClass }}">
                    + New Sale
                </a>

                <a href="{{ route('credits.temporary-sales.index') }}"
                   class="rounded-lg px-3 py-2 transition {{ $temporarySalesActive ? $activeClass : $normalClass }}">
                    Temporary Sales
                </a>

                <a href="{{ route('credits.daily-records.index') }}"
                   class="rounded-lg px-3 py-2 transition {{ $dailyRecordsActive ? $activeClass : $normalClass }}">
                    Daily Records
                </a>
                
                {{-- DESKTOP PROFILE DROPDOWN --}}
                @auth
                    <div class="relative ml-2 group">

                        <button type="button"
                                class="flex items-center gap-2 rounded-lg px-3 py-2 text-slate-200 hover:bg-slate-800 hover:text-white">

                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-600 font-bold text-white">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>

                            <span class="max-w-28 truncate">
                                {{ auth()->user()->name }}
                            </span>

                            <svg class="h-4 w-4 transition-transform group-hover:rotate-180"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M19 9l-7 7-7-7"/>
                            </svg>

                        </button>

                        {{-- PROFILE MENU --}}
                        <div class="invisible absolute right-0 top-full z-50 w-48 rounded-lg border border-slate-200 bg-white py-2 text-sm text-slate-700 opacity-0 shadow-xl transition-all group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">

                            <a href="{{ route('credits.profile') }}"
                               class="block px-4 py-3 hover:bg-slate-100 hover:text-blue-600">
                                👤 View Profile
                            </a>

                            <div class="border-t border-slate-200"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit"
                                        class="w-full px-4 py-3 text-left text-red-600 hover:bg-red-50">
                                    🚪 Logout
                                </button>
                            </form>

                        </div>

                    </div>
                @endauth

            </nav>

            {{-- MOBILE / TABLET MENU BUTTON --}}
            <button
                type="button"
                id="mobileMenuButton"
                class="rounded-lg border border-slate-600 px-3 py-2 text-sm lg:hidden"
                aria-expanded="false"
                aria-controls="mobileMenu">

                ☰ Menu

            </button>

        </div>

        {{-- MOBILE NAVIGATION --}}
        <div id="mobileMenu"
             class="hidden border-t border-slate-700 px-4 py-4 lg:hidden">

            <nav class="flex flex-col gap-2 text-sm">

                <a href="{{ route('credits.index') }}"
                   class="rounded-lg px-3 py-3 transition {{ $dashboardActive ? $activeClass : $normalClass }}">
                    Dashboard

                    @if($dashboardActive)
                        <span class="float-right text-xs">● Active</span>
                    @endif
                </a>

                <a href="{{ route('credits.index') }}"
                   class="rounded-lg px-3 py-3 transition {{ $customersActive ? $activeClass : $normalClass }}">
                    Customers

                    @if($customersActive)
                        <span class="float-right text-xs">● Active</span>
                    @endif
                </a>

                <a href="{{ route('credits.purchases.index') }}"
                   class="rounded-lg px-3 py-3 transition {{ $purchaseActive ? $activeClass : $normalClass }}">
                    🛒 Purchase

                    @if($purchaseActive)
                        <span class="float-right text-xs">● Active</span>
                    @endif
                </a>

                <a href="{{ route('credits.products.index') }}"
                   class="rounded-lg px-3 py-3 transition {{ $productsActive ? $activeClass : $normalClass }}">
                    Products

                    @if($productsActive)
                        <span class="float-right text-xs">● Active</span>
                    @endif
                </a>

                <a href="{{ route('credits.categories.index') }}"
                    class="rounded-lg px-3 py-3 transition {{ $categoriesActive ? $activeClass : $normalClass }}">
                    Categories

                    @if($categoriesActive)
                        <span class="float-right text-xs">● Active</span>
                    @endif
                </a>

                <a href="{{ route('credits.sales.create') }}"
                   class="rounded-lg px-3 py-3 transition {{ $newSaleActive ? $activeClass : $normalClass }}">
                    + New Sale

                    @if($newSaleActive)
                        <span class="float-right text-xs">● Active</span>
                    @endif
                </a>

                <a href="{{ route('credits.temporary-sales.index') }}"
                   class="rounded-lg px-3 py-3 transition {{ $temporarySalesActive ? $activeClass : $normalClass }}">
                    Temporary Sales

                    @if($temporarySalesActive)
                        <span class="float-right text-xs">● Active</span>
                    @endif
                </a>

                <a href="{{ route('credits.daily-records.index') }}"
                   class="rounded-lg px-3 py-3 transition {{ $dailyRecordsActive ? $activeClass : $normalClass }}">
                    Daily Records

                    @if($dailyRecordsActive)
                        <span class="float-right text-xs">● Active</span>
                    @endif
                </a>

                {{-- MOBILE PROFILE DROPDOWN --}}
                @auth

                    <details class="border-t border-slate-700 pt-3">

                        <summary class="flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-3 text-slate-200 hover:bg-slate-800">

                            <span class="flex items-center gap-2">

                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-600 font-bold text-white">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>

                                {{ auth()->user()->name }}

                            </span>

                            <span>⌄</span>

                        </summary>

                        <div class="mt-2 space-y-2 pl-3">

                            <a href="{{ route('credits.profile') }}"
                               class="block rounded-lg px-3 py-3 text-slate-200 hover:bg-slate-800">
                                👤 View Profile
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit"
                                        class="w-full rounded-lg border border-slate-600 px-3 py-3 text-left text-red-400 hover:bg-slate-800">
                                    🚪 Logout
                                </button>
                            </form>

                        </div>

                    </details>

                @endauth

            </nav>

        </div>

    </header>

    {{-- MAIN CONTENT --}}
    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 lg:px-8">

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if(session('error'))
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">

                <p class="font-semibold">
                    Please correct the following:
                </p>

                <ul class="mt-1 list-inside list-disc">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        {{-- PAGE CONTENT --}}
        @yield('content')

    </main>

    {{-- FOOTER --}}
    <footer class="mt-auto bg-slate-900 text-slate-300">

        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">

                {{-- ABOUT --}}
                <div>

                    <h3 class="mb-3 text-lg font-bold text-white">
                        💳 Rabin Credit Manager
                    </h3>

                    <p class="text-sm leading-6 text-slate-400">
                        A simple and reliable credit management system
                        to manage customers, credit sales, payments,
                        and outstanding balances.
                    </p>

                </div>

                {{-- QUICK LINKS --}}
                <div>

                    <h3 class="mb-3 text-base font-semibold text-white">
                        Quick Links
                    </h3>

                    <ul class="space-y-2 text-sm">

                        <li>
                            <a href="{{ route('credits.index') }}"
                               class="hover:text-blue-400">
                                Customers
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('credits.sales.create') }}"
                               class="hover:text-blue-400">
                                Create Credit Sale
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('credits.temporary-sales.index') }}"
                               class="hover:text-blue-400">
                                Temporary Sales
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('credits.purchases.index') }}"
                               class="hover:text-blue-400">
                                Purchase
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('credits.categories.index') }}"
                            class="hover:text-blue-400">
                                Categories
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('credits.products.index') }}"
                               class="hover:text-blue-400">
                                Products
                            </a>
                        </li>

                    </ul>

                </div>

                {{-- CONTACT INFORMATION --}}
                <div>

                    <h3 class="mb-3 text-base font-semibold text-white">
                        Contact Information
                    </h3>

                    <ul class="space-y-3 text-sm text-slate-400">

                        <li>
                            Nepal
                        </li>

                        <li>
                            <a href="tel:+9779811349989"
                               class="hover:text-blue-400">
                                +977-9811349989, 9842021259
                            </a>
                        </li>

                        <li>
                            <a href="mailto:rc2583463@gmail.com"
                               class="hover:text-blue-400">
                                rc2583463@gmail.com
                            </a>
                        </li>

                    </ul>

                </div>

            </div>

            {{-- COPYRIGHT --}}
            <div class="mt-8 border-t border-slate-700 pt-5">

                <div class="flex flex-col items-center justify-between gap-3 text-center text-xs text-slate-400 sm:flex-row sm:text-left">

                    <p>
                        &copy; {{ date('Y') }} Credit Sales Management.
                        All Rights Reserved.
                    </p>

                    <p>
                        Developed by
                        <span class="font-semibold text-white">
                            Rabin Kumar Chaudhary
                        </span>
                    </p>

                </div>

            </div>

        </div>

    </footer>

    {{-- MOBILE MENU JAVASCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const menuButton = document.getElementById('mobileMenuButton');
            const mobileMenu = document.getElementById('mobileMenu');

            if (menuButton && mobileMenu) {

                menuButton.addEventListener('click', function () {

                    const isHidden = mobileMenu.classList.toggle('hidden');

                    menuButton.setAttribute('aria-expanded', String(!isHidden));

                    menuButton.textContent = isHidden ? '☰ Menu' : '✕ Close';

                });

            }

        });
    </script>

    {{-- PAGE-SPECIFIC JAVASCRIPT --}}
    @stack('scripts')

</body>
</html>
