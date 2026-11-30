<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'My Account') - Rabin Credit Manager</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex min-h-screen flex-col bg-slate-100 text-slate-800">

    @php
        $loggedCustomer = auth('customer')->user();

        $profilePhoto = $loggedCustomer && $loggedCustomer->photo
            ? \Illuminate\Support\Facades\Storage::url($loggedCustomer->photo)
            : null;

        $profileInitial = $loggedCustomer
            ? strtoupper(substr($loggedCustomer->name, 0, 1))
            : 'C';

        $cartCount = collect(session('customer_cart', []))->sum('quantity');

        // Active navigation styles
        $dashboardActive = request()->routeIs('customer.dashboard');
        $productsActive = request()->routeIs('customer.products.*');
        $cartActive = request()->routeIs('customer.cart.*');
        $profileActive = request()->routeIs('customer.profile');
    @endphp


    {{-- HEADER --}}
    <header class="relative z-50 bg-slate-900 text-white shadow">

        <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-4">

            {{-- LOGO --}}
            <a href="{{ route('customer.dashboard') }}"
               class="shrink-0 text-lg font-bold">
                💳 Rabin Kirana Store
            </a>


            {{-- DESKTOP NAVIGATION --}}
            <div class="hidden items-center gap-2 text-sm md:flex">

                {{-- DASHBOARD --}}
                <a href="{{ route('customer.dashboard') }}"
                   class="inline-flex items-center gap-2 rounded-lg px-3 py-2 font-semibold transition
                   {{ $dashboardActive
                        ? 'bg-blue-600 text-white shadow'
                        : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                    🏠 Dashboard
                </a>


                {{-- PRODUCTS --}}
                <a href="{{ route('customer.products.index') }}"
                   class="inline-flex items-center gap-2 rounded-lg px-3 py-2 font-semibold transition
                   {{ $productsActive
                        ? 'bg-indigo-600 text-white shadow'
                        : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                    🛍️ Products
                </a>


                {{-- CART --}}
                <a href="{{ route('customer.cart.index') }}"
                   class="inline-flex items-center gap-2 rounded-lg px-3 py-2 font-semibold transition
                   {{ $cartActive
                        ? 'bg-emerald-600 text-white shadow'
                        : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                    🛒 Cart

                    <span class="rounded-full px-2 py-0.5 text-xs
                        {{ $cartActive
                            ? 'bg-white text-emerald-700'
                            : 'bg-slate-700 text-white' }}">

                        {{ $cartCount }}

                    </span>
                </a>


                {{-- PROFILE PHOTO --}}
                @if($profilePhoto)

                    <a href="{{ $profilePhoto }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       title="View full profile photo"
                       class="shrink-0">

                        <img src="{{ $profilePhoto }}"
                             alt="{{ $loggedCustomer->name }}"
                             class="h-10 w-10 rounded-full border-2 border-white object-cover transition hover:scale-110 hover:ring-2 hover:ring-blue-400">

                    </a>

                @else

                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border-2 border-white bg-blue-600 text-lg font-bold">
                        {{ $profileInitial }}
                    </div>

                @endif


                {{-- PROFILE LINK --}}
                @if($loggedCustomer)

                    <a href="{{ route('customer.profile') }}"
                       class="rounded-lg px-3 py-2 font-semibold transition
                       {{ $profileActive
                            ? 'bg-blue-600 text-white'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                        👤 {{ $loggedCustomer->name }}

                    </a>

                @endif


                {{-- LOGOUT --}}
                <form method="POST" action="{{ route('customer.logout') }}">
                    @csrf

                    <button type="submit"
                            class="rounded-lg border border-slate-600 px-3 py-2 text-slate-300 transition hover:border-red-500 hover:bg-red-600 hover:text-white">

                        Logout

                    </button>
                </form>

            </div>


            {{-- MOBILE HAMBURGER --}}
            <button type="button"
                    id="mobileMenuButton"
                    aria-label="Open navigation menu"
                    aria-expanded="false"
                    aria-controls="mobileMenu"
                    class="flex h-10 w-10 items-center justify-center rounded-lg border border-slate-600 text-white transition hover:bg-slate-800 md:hidden">

                <svg id="menuOpenIcon"
                     xmlns="http://www.w3.org/2000/svg"
                     class="h-7 w-7"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M4 6h16M4 12h16M4 18h16"/>

                </svg>

                <svg id="menuCloseIcon"
                     xmlns="http://www.w3.org/2000/svg"
                     class="hidden h-7 w-7"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M6 18L18 6M6 6l12 12"/>

                </svg>

            </button>

        </div>


        {{-- MOBILE MENU --}}
        <div id="mobileMenu"
             class="hidden border-t border-slate-700 bg-slate-900 px-4 py-4 md:hidden">

            <div class="space-y-3">

                {{-- MOBILE CUSTOMER PROFILE --}}
                <div class="flex items-center gap-3 border-b border-slate-700 pb-4">

                    @if($profilePhoto)

                        <img src="{{ $profilePhoto }}"
                             alt="{{ $loggedCustomer->name }}"
                             class="h-11 w-11 rounded-full border-2 border-white object-cover">

                    @else

                        <div class="flex h-11 w-11 items-center justify-center rounded-full border-2 border-white bg-blue-600 text-lg font-bold">
                            {{ $profileInitial }}
                        </div>

                    @endif

                    <div>
                        <p class="font-semibold text-white">
                            {{ $loggedCustomer->name ?? 'Customer' }}
                        </p>

                        <p class="text-xs text-slate-400">
                            Customer Account
                        </p>
                    </div>

                </div>


                {{-- MOBILE DASHBOARD --}}
                <a href="{{ route('customer.dashboard') }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 font-semibold transition
                   {{ $dashboardActive
                        ? 'bg-blue-600 text-white'
                        : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                    🏠 Dashboard

                    @if($dashboardActive)
                        <span class="ml-auto text-xs">● Active</span>
                    @endif

                </a>


                {{-- MOBILE PRODUCTS --}}
                <a href="{{ route('customer.products.index') }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 font-semibold transition
                   {{ $productsActive
                        ? 'bg-indigo-600 text-white'
                        : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                    🛍️ Products

                    @if($productsActive)
                        <span class="ml-auto text-xs">● Active</span>
                    @endif

                </a>


                {{-- MOBILE CART --}}
                <a href="{{ route('customer.cart.index') }}"
                   class="flex items-center justify-between rounded-lg px-4 py-3 font-semibold transition
                   {{ $cartActive
                        ? 'bg-emerald-600 text-white'
                        : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                    <span>🛒 Shopping Cart</span>

                    <span class="flex items-center gap-2">

                        <span class="rounded-full px-3 py-1 text-xs font-bold
                            {{ $cartActive
                                ? 'bg-white text-emerald-700'
                                : 'bg-slate-700 text-white' }}">

                            {{ $cartCount }}

                        </span>

                        @if($cartActive)
                            <span class="text-xs">Active</span>
                        @endif

                    </span>

                </a>


                {{-- MOBILE PROFILE --}}
                <a href="{{ route('customer.profile') }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 font-semibold transition
                   {{ $profileActive
                        ? 'bg-blue-600 text-white'
                        : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                    👤 My Profile

                    @if($profileActive)
                        <span class="ml-auto text-xs">● Active</span>
                    @endif

                </a>


                {{-- MOBILE LOGOUT --}}
                <form method="POST" action="{{ route('customer.logout') }}">
                    @csrf

                    <button type="submit"
                            class="w-full rounded-lg border border-red-500/50 bg-red-600 px-4 py-3 text-left font-semibold text-white transition hover:bg-red-700">

                        🚪 Logout

                    </button>
                </form>

            </div>

        </div>

    </header>


    {{-- MAIN CONTENT --}}
    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 lg:px-8">

        @if(session('success'))

            <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>

        @endif

        @if(session('error'))

            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>

        @endif

        @yield('content')

    </main>


    {{-- FOOTER --}}
    <footer class="mt-10 bg-slate-900 text-slate-300">

        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-5 py-10 sm:grid-cols-2 lg:grid-cols-4">

            {{-- SHOP INFORMATION --}}
            <div>

                <h2 class="mb-4 text-lg font-bold text-white">
                    💳 Credit Sales Management
                </h2>

                <p class="text-sm leading-6 text-slate-400">
                    Welcome to our Rabin Kirana Store.
                    View your purchases, payment history and
                    outstanding balance anytime.
                </p>

                <p class="mt-4 text-sm text-slate-400">
                    Thank you for being our valued customer.
                </p>

                <a href="{{ route('customer.products.index') }}"
                   class="mt-4 inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">

                    🛍️ Explore Products

                </a>

            </div>


            {{-- CONTACT --}}
            <div>

                <h2 class="mb-4 text-lg font-bold text-white">
                    Contact Us
                </h2>

                <div class="space-y-3 text-sm">

                    <p>
                        <span class="mr-2">📞</span>

                        <a href="tel:+9779811349989"
                           class="transition hover:text-white">
                            +977 9811349989
                        </a>
                    </p>

                    <p>
                        <span class="mr-2">💬</span>

                        <a href="https://wa.me/9779816321861"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="transition hover:text-green-400">
                            Chat on WhatsApp
                        </a>
                    </p>

                    <p>
                        <span class="mr-2">✉️</span>

                        <a href="mailto:rc2583463@gmail.com"
                           class="break-all transition hover:text-white">
                            rc2583463@gmail.com
                        </a>
                    </p>

                </div>

            </div>


            {{-- ADDRESS --}}
            <div>

                <h2 class="mb-4 text-lg font-bold text-white">
                    Our Location
                </h2>

                <div class="space-y-3 text-sm text-slate-400">

                    <p>📍 Gadhi-2, Aurabani, school tole</p>
                    <p>🏘️ Gadhi Gaupalika / Sunsari</p>
                    <p>🇳🇵 Nepal</p>

                </div>

            </div>


            {{-- ESEWA QR --}}
            <div>

                <h2 class="mb-4 text-lg font-bold text-white">
                    Pay with eSewa
                </h2>

                <div class="inline-block rounded-xl bg-white p-3">

                    <img
                        src="{{ asset('images/esewa-qr.png') }}"
                        alt="eSewa QR Code"
                        class="h-40 w-40 object-contain"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                    >

                    <div class="hidden h-40 w-40 items-center justify-center bg-slate-100 text-center text-xs text-slate-500">
                        Upload your eSewa QR image
                    </div>

                </div>

                <p class="mt-3 text-sm text-slate-400">
                    Scan the QR code using your eSewa app to make a payment.
                </p>

                <p class="mt-2 text-xs leading-5 text-yellow-400">
                    Please verify the receiver name before paying and
                    take a screenshot of the payment confirmation for
                    your records along with the reference number.
                    Send it to us for confirmation on WhatsApp.
                    Otherwise your payment will not be recorded.
                </p>

            </div>

        </div>


        {{-- COPYRIGHT --}}
        <div class="border-t border-slate-700">

            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-5 py-5 text-center text-xs text-slate-400 sm:flex-row">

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

    </footer>


    {{-- MOBILE MENU SCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const menuButton = document.getElementById('mobileMenuButton');
            const mobileMenu = document.getElementById('mobileMenu');
            const openIcon = document.getElementById('menuOpenIcon');
            const closeIcon = document.getElementById('menuCloseIcon');

            if (!menuButton || !mobileMenu) {
                return;
            }

            menuButton.addEventListener('click', function () {

                const isOpening = mobileMenu.classList.contains('hidden');

                mobileMenu.classList.toggle('hidden');

                openIcon.classList.toggle('hidden', !isOpening);
                closeIcon.classList.toggle('hidden', isOpening);

                menuButton.setAttribute(
                    'aria-expanded',
                    isOpening ? 'true' : 'false'
                );

                menuButton.setAttribute(
                    'aria-label',
                    isOpening ? 'Close navigation menu' : 'Open navigation menu'
                );

            });

        });
    </script>

</body>
</html>
