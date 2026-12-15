<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $settings->site_name }} | @yield('title')</title>
    <meta name="description"
        content="Swift and Secure Money Transfer to any UK bank account will become a breeze with {{$settings->site_name}}." />
    <link rel="shortcut icon" href="{{ asset('storage/app/public/' . $settings->favicon) }}" />


    @include('partials.portal-theme', ['includeAccent' => true])

    <script>
        (function () {
            var savedTheme = localStorage.getItem('lex_theme_mode');
            var isDark = savedTheme === 'dark';
            document.documentElement.classList.toggle('dark', isDark);
            document.documentElement.setAttribute('data-theme', isDark ? 'dark' : 'light');
        })();
    </script>

    @if(isset($appearanceSettings) && $appearanceSettings->custom_css)
    <style>
        {!! $appearanceSettings->custom_css !!}
    </style>
    @endif

    @if(isset($appearanceSettings) && $appearanceSettings->disable_animations)
    <style>
        * {
            animation: none !important;
            transition: none !important;
        }
    </style>
    @endif

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Custom Fonts -->
    <style>
        @font-face {
            font-family: Graphik;
            font-weight: 400;
            src: url("{{ asset('dash2/konanauth/public/public/asset/fonts/Graphik/GraphikRegular.otf') }}");
        }

        @font-face {
            font-family: Graphik;
            font-weight: 500;
            src: url("{{ asset('dash2/konanauth/public/asset/fonts/Graphik/GraphikRegular.otf') }}");
        }

        @font-face {
            font-family: Graphik;
            font-weight: 700;
            src: url("{{ asset('dash2/konanauth/public/asset/fonts/Graphik/GraphikMedium.otf') }}");
        }

        @font-face {
            font-family: Graphik;
            font-weight: 800;
            src: url("{{ asset('dash2/konanauth/public/asset/fonts/Graphik/GraphikBold.otf ') }}");
        }

        @font-face {
            font-family: Graphik;
            font-weight: 900;
            src: url("{{ asset('dash2/konanauth/public/asset/fonts/Graphik/GraphikMedium.otf') }}");
        }

        body {
            font-family: "Graphik", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-color, #f2f6f5);
            color: var(--text-color, #141f1b);
            overflow-wrap: break-word;
        }
        [x-cloak] {
            display: none !important;
        }
        /* Keep Google Translate widget offscreen while using the inline header pill */
        .gtranslate_wrapper,
        #google_translate_element {
            position: fixed !important;
            left: -9999px !important;
            top: -9999px !important;
            opacity: 0 !important;
            pointer-events: none !important;
        }
        .goog-te-banner-frame.skiptranslate,
        iframe.goog-te-banner-frame,
        body > .skiptranslate {
            display: none !important;
        }
        body {
            top: 0px !important;
        }

        /* Dark Mode Theme Overrides */
        html.dark,
        html.dark body {
            background-color: #0b1411 !important;
            color: #eef4f1 !important;
        }
        html.dark .page-loading {
            background-color: #0b1411 !important;
        }
        html.dark header,
        html.dark footer,
        html.dark .bg-white {
            background-color: #111d19 !important;
        }
        html.dark .bg-gray-50,
        html.dark .bg-\[\#f2f6f5\],
        html.dark .bg-\[\#f8faf9\],
        html.dark .bg-\[\#f4faf7\] {
            background-color: #162620 !important;
        }
        html.dark .bg-gray-100 {
            background-color: #1a2d26 !important;
        }
        html.dark .hover\:bg-gray-50:hover,
        html.dark .hover\:bg-gray-100:hover,
        html.dark .hover\:bg-\[\#eef7f4\]:hover,
        html.dark .hover\:bg-\[\#f7fbf9\]:hover {
            background-color: #1c3029 !important;
        }
        html.dark .border-gray-100,
        html.dark .border-gray-200,
        html.dark .border-\[\#e6ebe8\],
        html.dark .border-\[\#eceeed\],
        html.dark .border-\[\#dce3df\],
        html.dark .border-\[\#d6e0dc\],
        html.dark .border-\[\#edf2ef\],
        html.dark .border-\[\#eef1ef\],
        html.dark .border-\[\#dce5e1\],
        html.dark .divide-\[\#f3f6f5\] > :not([hidden]) ~ :not([hidden]) {
            border-color: #233831 !important;
        }
        html.dark .text-\[\#141f1b\],
        html.dark .text-gray-900,
        html.dark .text-gray-800 {
            color: #f0f6f3 !important;
        }
        html.dark .text-gray-700,
        html.dark .text-gray-600,
        html.dark .text-\[\#45544e\] {
            color: #c1d0ca !important;
        }
        html.dark .text-gray-500,
        html.dark .text-gray-400,
        html.dark .text-\[\#6c7873\],
        html.dark .text-\[\#788580\],
        html.dark .text-\[\#5c6863\] {
            color: #8fa39b !important;
        }
        html.dark .text-\[\#016646\]:not(.bg-\[\#016646\]) {
            color: #34d399 !important;
        }
        html.dark .bg-primary-50 {
            background-color: rgba(1, 102, 70, 0.22) !important;
            border-color: rgba(52, 211, 153, 0.28) !important;
        }
        html.dark .text-primary-800,
        html.dark .text-primary-700 {
            color: #6ee7b7 !important;
        }
        html.dark .lex-status-active {
            background-color: rgba(16, 185, 129, 0.16) !important;
            border-color: rgba(52, 211, 153, 0.35) !important;
            color: #6ee7b7 !important;
        }
        html.dark .lex-status-inactive {
            background-color: rgba(239, 68, 68, 0.16) !important;
            border-color: rgba(248, 113, 113, 0.35) !important;
            color: #fca5a5 !important;
        }
        html.dark section[aria-label="Account summary"] * {
            color: #ffffff !important;
        }
        html.dark input:not([type="submit"]):not([type="button"]):not([type="checkbox"]):not([type="radio"]),
        html.dark select,
        html.dark textarea {
            background-color: #162620 !important;
            border-color: #284138 !important;
            color: #f0f6f3 !important;
        }
        html.dark input::placeholder,
        html.dark textarea::placeholder {
            color: #8fa39b !important;
        }
    </style>

    <!-- Modern Loading Animation -->
    <style>
        .page-loading {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100%;
            transition: all .4s .2s ease-in-out;
            background-color: #ffffff;
            visibility: hidden;
            z-index: 9999;
        }

        .page-loading.active {
            opacity: 1;
            visibility: visible;
        }

        .page-loading-inner {
            position: absolute;
            top: 50%;
            left: 0;
            width: 100%;
            text-align: center;
            transform: translateY(-50%);
            transition: opacity .2s ease-in-out;
            opacity: 0;
        }

        .page-loading.active>.page-loading-inner {
            opacity: 1;
        }

        .loading-container {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .loading-animation {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 80px;
            height: 80px;
            margin-bottom: 1rem;
            position: relative;
        }

        .loading-animation .circle {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 4px solid transparent;
            mix-blend-mode: overlay;
            animation: rotateCircle 1.5s linear infinite;
        }

        .loading-animation .circle:nth-child(1) {
            border-top-color: var(--primary-color);
            animation-delay: 0s;
        }

        .loading-animation .circle:nth-child(2) {
            border-right-color: var(--primary-color-light);
            animation-delay: 0.2s;
        }

        .loading-animation .circle:nth-child(3) {
            border-bottom-color: var(--secondary-color);
            animation-delay: 0.4s;
        }

        .loading-animation .circle:nth-child(4) {
            border-left-color: var(--primary-color-lightest);
            animation-delay: 0.6s;
        }

        .loading-animation .core {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: linear-gradient(45deg, var(--primary-color-light), var(--primary-color-dark));
            box-shadow: 0 0 15px rgba(1, 102, 70, 0.45);
            animation: pulse 1s ease-in-out infinite alternate;
        }

        .page-loading .text {
            color: var(--primary-color);
            font-weight: 500;
            letter-spacing: 0.05em;
            margin-top: 0.5rem;
            font-size: 0.875rem;
            background: linear-gradient(90deg, var(--primary-color-dark), var(--primary-color-light), var(--primary-color-dark));
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradient 2s linear infinite;
        }

        @keyframes rotateCircle {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes pulse {
            from {
                transform: scale(0.8);
                opacity: 0.8;
            }

            to {
                transform: scale(1.2);
                opacity: 1;
            }
        }

        @keyframes gradient {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
    @laravelPWA
</head>

<body class="bg-[#f2f6f5] text-[#141f1b]" style="background-color: var(--bg-color, #f2f6f5); color: var(--text-color, #141f1b);">
    <!-- Modern Page Loader -->
    <div class="page-loading active">
        <div class="page-loading-inner">
            <div class="loading-container">
                <div class="loading-animation">
                    <div class="circle"></div>
                    <div class="circle"></div>
                    <div class="circle"></div>
                    <div class="circle"></div>
                    <div class="core"></div>
                </div>
                <div class="text">{{ $settings->site_name }} Banking</div>
            </div>
        </div>
    </div>


    <div class="gtranslate_wrapper" aria-hidden="true"></div>
    <div id="google_translate_element" class="gtranslate_wrapper" aria-hidden="true"></div>
    <script>
        window.gtranslateSettings = {
            default_language: "en",
            detect_browser_language: false,
            wrapper_selector: ".gtranslate_wrapper"
        };
        function googleTranslateElementInit() {
            if (window.google && window.google.translate && window.google.translate.TranslateElement) {
                new window.google.translate.TranslateElement({ pageLanguage: 'en', autoDisplay: false }, 'google_translate_element');
            }
        }
        function loadNativeGoogleTranslateFallback() {
            if (document.getElementById('lex-gt-fallback')) return;
            var s = document.createElement('script');
            s.id = 'lex-gt-fallback';
            s.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
            s.async = true;
            document.head.appendChild(s);
        }
    </script>
    <script src="https://cdn.gtranslate.net/widgets/latest/float.js" defer onerror="loadNativeGoogleTranslateFallback()"></script>

    <!-- Main Layout -->
    <div class="flex min-h-screen md:h-screen md:h-dvh md:overflow-hidden"
        x-data="{
            sidebarOpen: false,
            mobileMenuOpen: false,
            userDropdownOpen: false,
            notificationsOpen: false,
            darkMode: document.documentElement.classList.contains('dark'),
            toggleDarkMode() {
                this.darkMode = !this.darkMode;
                document.documentElement.classList.toggle('dark', this.darkMode);
                document.documentElement.setAttribute('data-theme', this.darkMode ? 'dark' : 'light');
                localStorage.setItem('lex_theme_mode', this.darkMode ? 'dark' : 'light');
            }
        }">
        <!-- Sidebar - Desktop -->
        <div class="hidden md:flex md:w-64 md:flex-col bg-white h-full border-r border-gray-200 shadow-sm">
            <div class="flex flex-col flex-grow pt-4 pb-3 overflow-y-auto">
                <!-- Logo -->
                <div class="flex items-center justify-center flex-shrink-0 px-4 mb-3">
                    <a href="/" class="flex items-center">
                        <img src="{{ asset('storage/app/public/'.$settings->logo)}}" alt="Logo" class="h-9 w-auto">
                    </a>
                </div>

                <!-- User Info Card - Desktop Sidebar -->
                <div class="px-4 mb-3">
                    <div class="bg-gray-50 rounded-xl p-3 shadow-sm border border-gray-100">
                        <div class="flex items-center mb-3">
                            <div class="flex-shrink-0 mr-3">
                                @php
                                    $initials = strtoupper(substr((string) Auth::user()->name, 0, 1) . substr((string) Auth::user()->lastname, 0, 1)) ?: 'U';
                                @endphp
                                @if(!empty(Auth::user()->profile_photo_path))
                                <img src="{{ asset('storage/app/public/photos/' . ltrim(Auth::user()->profile_photo_path, '/')) }}"
                                    alt="{{ Auth::user()->name }}"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                    class="h-10 w-10 rounded-full object-cover border-2 border-primary-100">
                                <div style="display:none;"
                                    class="h-10 w-10 rounded-full bg-primary-600 items-center justify-center text-white font-bold border-2 border-primary-100">
                                    {{ $initials }}
                                </div>
                                @else
                                <div
                                    class="h-10 w-10 rounded-full bg-primary-600 flex items-center justify-center text-white font-bold border-2 border-primary-100">
                                    {{ $initials }}
                                </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">
                                    {{ Auth::user()->name }} {{ Auth::user()->lastname }}
                                </p>
                                <p class="text-xs text-gray-500 truncate">
                                    ID: {{ Auth::user()->usernumber }}
                                </p>
                            </div>
                        </div>


                        <!-- KYC Verification Status -->
                        <div class="mb-3">
                            @if(Auth::user()->account_verify == 'Verified')
                            <div
                                class="flex items-center justify-center py-1 rounded-md bg-green-50 border border-green-100">
                                <span class="text-xs text-green-800 font-medium flex items-center">
                                    <i data-lucide="check-circle" class="h-3 w-3 mr-1"></i> KYC Verified
                                </span>
                            </div>
                            @elseif(strtolower((string) Auth::user()->account_verify) === 'under review')
                            <div
                                class="flex items-center justify-center py-1 rounded-md bg-yellow-50 border border-yellow-100">
                                <span class="text-xs text-yellow-800 font-medium flex items-center">
                                    <i data-lucide="clock" class="h-3 w-3 mr-1"></i> KYC Under Review
                                </span>
                            </div>
                            @else
                            <a href="{{ route('account.verify') }}"
                                class="flex items-center justify-center py-1 rounded-md bg-red-50 border border-red-100 hover:bg-red-100 transition-colors">
                                <span class="text-xs text-red-800 font-medium flex items-center">
                                    <i data-lucide="alert-circle" class="h-3 w-3 mr-1"></i> Verify KYC
                                </span>
                            </a>
                            @endif
                        </div>

                        <div class="flex space-x-2">
                            <a href="{{ route('profile') }}"
                                class="flex-1 inline-flex justify-center items-center px-2.5 py-1.5 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50">
                                <i data-lucide="user" class="h-3 w-3 mr-1"></i> Profile
                            </a>
                            <a href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();"
                                class="flex-1 inline-flex justify-center items-center px-2.5 py-1.5 border border-transparent shadow-sm text-xs font-medium rounded text-white bg-primary-600 hover:bg-primary-700">
                                <i data-lucide="log-out" class="h-3 w-3 mr-1"></i> Logout
                            </a>
                            <form id="logout-form-sidebar" action="{{ route('logout') }}" method="POST"
                                style="display: none;">
                                {{ csrf_field() }}
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Menu Items -->
                <nav class="flex-1 px-4 space-y-0.5">
                    <p class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider mt-2 mb-1">Main Menu</p>

                    <a href="{{ route('dashboard') }}"
                        class="flex items-center px-3 py-1.5 text-sm font-medium rounded-lg {{ request()->routeIs('dashboard') ? 'bg-primary-50 text-primary-700 border-l-4 border-primary-600 pl-2' : 'text-gray-700 hover:bg-gray-50' }}">
                        <i data-lucide="home"
                            class="mr-3 h-4 w-4 {{ request()->routeIs('dashboard') ? 'text-primary-600' : 'text-gray-500' }}"></i>
                        Dashboard
                    </a>

                    <a href="{{ route('accounthistory') }}"
                        class="flex items-center px-3 py-1.5 text-sm font-medium rounded-lg {{ request()->routeIs('accounthistory') ? 'bg-primary-50 text-primary-700 border-l-4 border-primary-600 pl-2' : 'text-gray-700 hover:bg-gray-50' }}">
                        <i data-lucide="activity"
                            class="mr-3 h-4 w-4 {{ request()->routeIs('accounthistory') ? 'text-primary-600' : 'text-gray-500' }}"></i>
                        Transactions
                    </a>

                    <!-- Cards Menu Item -->
                    <a href="{{ route('cards') }}"
                        class="flex items-center px-3 py-1.5 text-sm font-medium rounded-lg {{ request()->routeIs('cards*') ? 'bg-primary-50 text-primary-700 border-l-4 border-primary-600 pl-2' : 'text-gray-700 hover:bg-gray-50' }}">
                        <i data-lucide="credit-card"
                            class="mr-3 h-4 w-4 {{ request()->routeIs('cards*') ? 'text-primary-600' : 'text-gray-500' }}"></i>
                        Cards
                    </a>

                    <p class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider mt-2.5 mb-1">Transfers</p>

                    <a href="{{ route('internationaltransfer') }}"
                        class="flex items-center px-3 py-1.5 text-sm font-medium rounded-lg {{ request()->routeIs('internationaltransfer') ? 'bg-primary-50 text-primary-700 border-l-4 border-primary-600 pl-2' : 'text-gray-700 hover:bg-gray-50' }}">
                        <i data-lucide="globe"
                            class="mr-3 h-4 w-4 {{ request()->routeIs('internationaltransfer') ? 'text-primary-600' : 'text-gray-500' }}"></i>
                        Bank Transfer
                    </a>

                    <a href="{{ route('deposits') }}"
                        class="flex items-center px-3 py-1.5 text-sm font-medium rounded-lg {{ request()->routeIs('deposits') ? 'bg-primary-50 text-primary-700 border-l-4 border-primary-600 pl-2' : 'text-gray-700 hover:bg-gray-50' }}">
                        <i data-lucide="download"
                            class="mr-3 h-4 w-4 {{ request()->routeIs('deposits') ? 'text-primary-600' : 'text-gray-500' }}"></i>
                        Deposit
                    </a>

                    <!-- Cheque Deposit Link -->
                    <a href="{{ route('cheque.deposit') }}"
                        class="flex items-center px-3 py-1.5 text-sm font-medium rounded-lg {{ request()->routeIs('cheque.deposit') ? 'bg-primary-50 text-primary-700 border-l-4 border-primary-600 pl-2' : 'text-gray-700 hover:bg-gray-50' }}">
                        <i data-lucide="file-text"
                            class="mr-3 h-4 w-4 {{ request()->routeIs('cheque.deposit') ? 'text-primary-600' : 'text-gray-500' }}"></i>
                        Cheque Deposit
                    </a>

                    <p class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider mt-2.5 mb-1">Services</p>

                    <a href="{{ route('loan') }}"
                        class="flex items-center px-3 py-1.5 text-sm font-medium rounded-lg {{ request()->routeIs('loan') ? 'bg-primary-50 text-primary-700 border-l-4 border-primary-600 pl-2' : 'text-gray-700 hover:bg-gray-50' }}">
                        <i data-lucide="credit-card"
                            class="mr-3 h-4 w-4 {{ request()->routeIs('loan') ? 'text-primary-600' : 'text-gray-500' }}"></i>
                        Loan Request
                    </a>

                    <a href="{{ route('irs-refund') }}"
                        class="flex items-center px-3 py-1.5 text-sm font-medium rounded-lg {{ request()->routeIs('irs-refund*') ? 'bg-primary-50 text-primary-700 border-l-4 border-primary-600 pl-2' : 'text-gray-700 hover:bg-gray-50' }}">
                        <i data-lucide="receipt"
                            class="mr-3 h-4 w-4 {{ request()->routeIs('irs-refund*') ? 'text-primary-600' : 'text-gray-500' }}"></i>
                        IRS Tax Refund
                    </a>

                    <a href="{{ route('veiwloan') }}"
                        class="flex items-center px-3 py-1.5 text-sm font-medium rounded-lg {{ request()->routeIs('veiwloan') ? 'bg-primary-50 text-primary-700 border-l-4 border-primary-600 pl-2' : 'text-gray-700 hover:bg-gray-50' }}">
                        <i data-lucide="history"
                            class="mr-3 h-4 w-4 {{ request()->routeIs('veiwloan') ? 'text-primary-600' : 'text-gray-500' }}"></i>
                        Loan History
                    </a>

                    <p class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider mt-2.5 mb-1">Account</p>

                    <a href="{{ route('profile') }}"
                        class="flex items-center px-3 py-1.5 text-sm font-medium rounded-lg {{ request()->routeIs('profile') ? 'bg-primary-50 text-primary-700 border-l-4 border-primary-600 pl-2' : 'text-gray-700 hover:bg-gray-50' }}">
                        <i data-lucide="settings"
                            class="mr-3 h-4 w-4 {{ request()->routeIs('profile') ? 'text-primary-600' : 'text-gray-500' }}"></i>
                        Settings
                    </a>

                    <a href="{{ route('support') }}"
                        class="flex items-center px-3 py-1.5 text-sm font-medium rounded-lg {{ request()->routeIs('support') ? 'bg-primary-50 text-primary-700 border-l-4 border-primary-600 pl-2' : 'text-gray-700 hover:bg-gray-50' }}">
                        <i data-lucide="help-circle"
                            class="mr-3 h-4 w-4 {{ request()->routeIs('support') ? 'text-primary-600' : 'text-gray-500' }}"></i>
                        Support Ticket
                    </a>
                </nav>
            </div>

            <!-- App Version -->
            <div class="p-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <i data-lucide="shield-check" class="h-4 w-4 text-green-500 mr-2"></i>
                        <span class="text-xs text-gray-500">Secure Banking</span>
                    </div>
                    <span class="text-xs text-gray-400">v1.2.0</span>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex flex-col flex-1 overflow-hidden">
            @php
                $headerFrozen = !empty(Auth::user()->account_frozen);
                $headerRawStatus = strtolower(trim((string) (Auth::user()->account_status ?? 'inactive')));
                $headerIsActive = !$headerFrozen && $headerRawStatus === 'active';
                $headerStatusLabel = $headerFrozen
                    ? 'Frozen'
                    : ($headerIsActive ? 'Active' : ($headerRawStatus === '' || $headerRawStatus === 'inactive' ? 'Inactive' : ucfirst($headerRawStatus)));
            @endphp
            <!-- Top Header -->
            <header class="bg-white border-b border-[#eceeed] z-20 sticky top-0 md:static">
                <div class="relative flex items-center justify-between gap-1.5 px-3 sm:px-6 py-2.5 sm:py-3 min-h-[56px]">
                    <!-- Mobile: Menu button + Account Status Pill -->
                    <div class="flex items-center gap-1 md:hidden shrink-0">
                        <button @click="sidebarOpen = false; mobileMenuOpen = !mobileMenuOpen" type="button"
                            class="inline-flex items-center justify-center w-9 h-10 -ml-1 text-[#141f1b] hover:bg-gray-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-600/30 transition-colors"
                            aria-label="Toggle menu">
                            <i data-lucide="menu" class="h-6 w-6" aria-hidden="true"></i>
                        </button>
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-semibold tracking-tight whitespace-nowrap {{ $headerIsActive ? 'lex-status-active bg-[#e4f6ea] text-[#016646] border border-[#c6ebd3]' : 'lex-status-inactive bg-[#fde8e8] text-[#9b2c2c] border border-[#fad1d1]' }}"
                            aria-label="Account status: {{ $headerStatusLabel }}">
                            <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $headerIsActive ? 'bg-[#16a34a]' : 'bg-[#dc2626]' }}"></span>
                            <span>{{ $headerStatusLabel }}</span>
                        </span>
                    </div>

                    <!-- Mobile Center: Flag / Language Selector Pill -->
                    <div class="md:hidden">
                        @include('partials.language-pill')
                    </div>

                    <!-- Desktop: Current Date + Account Status Pill -->
                    <div class="hidden md:flex md:flex-1 md:items-center md:gap-3">
                        <div class="text-sm text-gray-600 flex items-center">
                            <i data-lucide="calendar" class="h-4 w-4 mr-2 text-primary-600" aria-hidden="true"></i>
                            <span>{{ now()->format('l, F j, Y') }}</span>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold whitespace-nowrap {{ $headerIsActive ? 'lex-status-active bg-[#e4f6ea] text-[#016646] border border-[#c6ebd3]' : 'lex-status-inactive bg-[#fde8e8] text-[#9b2c2c] border border-[#fad1d1]' }}"
                            aria-label="Account status: {{ $headerStatusLabel }}">
                            <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $headerIsActive ? 'bg-[#16a34a]' : 'bg-[#dc2626]' }}"></span>
                            <span>{{ $headerStatusLabel }}</span>
                        </span>
                    </div>

                    <!-- Right Nav Items -->
                    <div class="flex items-center gap-1 sm:gap-2 md:gap-3 shrink-0">
                        <!-- Desktop Language / Region Pill -->
                        <div class="hidden md:block">
                            @include('partials.language-pill')
                        </div>

                        <!-- Light / Dark Mode Toggle (Mobile & Desktop) -->
                        <button type="button"
                            @click="toggleDarkMode()"
                            :aria-label="darkMode ? 'Switch to light mode' : 'Switch to dark mode'"
                            :title="darkMode ? 'Light mode' : 'Dark mode'"
                            class="inline-flex items-center justify-center w-9 h-9 rounded-xl text-[#141f1b] hover:bg-gray-100 border border-transparent hover:border-[#dce5e1] focus:outline-none focus:ring-2 focus:ring-primary-600/30 transition-colors">
                            <svg x-show="!darkMode" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                            </svg>
                            <svg x-show="darkMode" x-cloak class="h-[18px] w-[18px] text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="4"/>
                                <path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>
                            </svg>
                        </button>

                        <!-- Balance indicator (desktop only) -->
                        <div class="hidden md:flex items-center px-3 py-1.5 bg-primary-50 border border-primary-100 rounded-full">
                            <i data-lucide="wallet" class="h-4 w-4 text-primary-600 mr-2" aria-hidden="true"></i>
                            <span class="text-sm font-medium text-primary-800 tabular-nums">
                                {{ config('currencies.' . (Auth::user()->currency ?: 'USD'), '$') }}{{ number_format((float) Auth::user()->account_bal, 2, '.', ',') }}
                            </span>
                        </div>

                        <!-- Notification Bell -->
                        <div class="relative">
                            <button @click="notificationsOpen = !notificationsOpen; userDropdownOpen = false"
                                type="button"
                                aria-label="Notifications"
                                class="relative inline-flex items-center justify-center w-9 h-9 text-[#141f1b] hover:bg-gray-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-600/30 transition-colors">
                                <i data-lucide="bell" class="h-5 w-5 sm:h-6 sm:w-6" aria-hidden="true"></i>
                                @if(Auth::user()->unreadNotificationsCount() > 0)
                                <span class="absolute top-2 right-2 w-2 h-2 bg-[#eab308] rounded-full ring-2 ring-white"></span>
                                @endif
                            </button>

                            <!-- Notification dropdown -->
                            <div x-show="notificationsOpen" x-cloak @click.away="notificationsOpen = false"
                                class="origin-top-right absolute -right-10 sm:right-0 mt-2 w-[calc(100vw-24px)] max-w-[320px] sm:w-80 rounded-xl shadow-lg py-1 bg-white ring-1 ring-black/10 focus:outline-none z-50"
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="transform opacity-100 scale-100"
                                x-transition:leave-end="transform opacity-0 scale-95">
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-sm font-semibold text-gray-900">Notifications</h3>
                                        <form action="{{ route('notifications.read.all') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-xs text-black hover:text-primary-500">Mark
                                                all as read</button>
                                        </form>
                                    </div>
                                </div>

                                <!-- Notification items -->
                                <div class="max-h-60 overflow-y-auto">
                                    @php
                                    $notifications = Auth::user()->notifications()->latest()->take(5)->get();
                                    @endphp

                                    @forelse($notifications as $notification)
                                    <a href="{{ route('notifications.read', $notification->id) }}"
                                        class="block px-4 py-3 hover:bg-gray-50 transition {{ $notification->is_read ? 'opacity-60' : '' }}">
                                        <div class="flex">
                                            <div class="flex-shrink-0">
                                                <div class="flex items-center justify-center h-9 w-9 rounded-full 
                                                        @if($notification->type == 'success') bg-green-100 text-green-500 
                                                        @elseif($notification->type == 'warning') bg-yellow-100 text-yellow-500 
                                                        @elseif($notification->type == 'danger') bg-red-100 text-red-500 
                                                        @else bg-blue-100 text-blue-500 @endif">
                                                    <i data-lucide="{{ $notification->icon ?? 'bell' }}"
                                                        class="h-5 w-5"></i>
                                                </div>
                                            </div>
                                            <div class="ml-3 flex-1">
                                                @if($notification->title)
                                                <p class="text-sm font-medium text-gray-900">{{ $notification->title }}
                                                </p>
                                                @endif
                                                <p class="text-sm text-gray-600 line-clamp-2">{{ $notification->message
                                                    }}</p>
                                                <p class="text-xs text-gray-500 mt-1">{{
                                                    $notification->created_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                    </a>
                                    @empty
                                    <div class="py-6 text-center">
                                        <i data-lucide="inbox" class="h-8 w-8 mx-auto text-gray-300 mb-1"></i>
                                        <p class="text-sm text-gray-500">No notifications yet</p>
                                    </div>
                                    @endforelse
                                </div>

                                <div class="px-4 py-3 border-t border-gray-100 text-center">
                                    <a href="{{ route('notifications') }}"
                                        class="text-sm font-medium text-black hover:text-primary-500">View all
                                        notifications</a>
                                </div>
                            </div>
                        </div>

                        <!-- User Profile Dropdown (Mobile & Desktop) -->
                        <div class="relative">
                            <button @click="userDropdownOpen = !userDropdownOpen; notificationsOpen = false"
                                type="button"
                                class="flex items-center max-w-xs text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-primary-600/30"
                                id="user-menu-button" :aria-expanded="userDropdownOpen.toString()" aria-haspopup="true">
                                <span class="sr-only">Open user menu</span>
                                @php
                                    $headerInitials = strtoupper(substr((string) Auth::user()->name, 0, 1) . substr((string) Auth::user()->lastname, 0, 1)) ?: 'U';
                                @endphp
                                @if(!empty(Auth::user()->profile_photo_path))
                                <img class="h-8 w-8 rounded-full object-cover border-2 border-[#dce5e1]"
                                    src="{{ asset('storage/app/public/photos/' . ltrim(Auth::user()->profile_photo_path, '/')) }}"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                    alt="{{ Auth::user()->name }}">
                                <div style="display:none;"
                                    class="h-8 w-8 rounded-full bg-primary-600 text-white items-center justify-center text-xs font-semibold border-2 border-primary-100">
                                    {{ $headerInitials }}
                                </div>
                                @else
                                <div
                                    class="h-8 w-8 rounded-full bg-primary-600 text-white flex items-center justify-center text-xs font-semibold border-2 border-primary-100">
                                    {{ $headerInitials }}
                                </div>
                                @endif
                            </button>

                            <!-- User dropdown menu -->
                            <div x-show="userDropdownOpen" x-cloak @click.away="userDropdownOpen = false"
                                class="origin-top-right absolute right-0 mt-2 w-48 rounded-lg shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50"
                                role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1"
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="transform opacity-100 scale-100"
                                x-transition:leave-end="transform opacity-0 scale-95">
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }} {{
                                        Auth::user()->lastname }}</p>
                                    <p class="text-xs text-gray-500 mt-1">ID: {{ Auth::user()->usernumber }}</p>

                                    <!-- KYC Verification Status -->
                                    @if(Auth::user()->account_verify == 'Verified')
                                    <div class="mt-2 flex items-center">
                                        <span
                                            class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800 flex items-center">
                                            <i data-lucide="check-circle" class="h-3 w-3 mr-1"></i> Verified
                                        </span>
                                    </div>
                                    @elseif(strtolower((string) Auth::user()->account_verify) === 'under review')
                                    <div class="mt-2 flex items-center">
                                        <span
                                            class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 flex items-center">
                                            <i data-lucide="clock" class="h-3 w-3 mr-1"></i> Under Review
                                        </span>
                                    </div>
                                    @else
                                    <div class="mt-2">
                                        <a href="{{ route('account.verify') }}"
                                            class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 hover:bg-red-200 flex items-center w-max">
                                            <i data-lucide="alert-circle" class="h-3 w-3 mr-1"></i> Verify Account
                                        </a>
                                    </div>
                                    @endif
                                </div>

                                <a href="{{ route('support') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center"
                                    role="menuitem">
                                    <i data-lucide="help-circle" class="h-4 w-4 mr-3 text-gray-500"></i> Support Ticket
                                </a>
                                <a href="{{ route('profile') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center"
                                    role="menuitem">
                                    <i data-lucide="user" class="h-4 w-4 mr-3 text-gray-500"></i> My Profile
                                </a>
                                <a href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center"
                                    role="menuitem">
                                    <i data-lucide="log-out" class="h-4 w-4 mr-3 text-gray-500"></i> Sign Out
                                </a>
                                <form id="logout-form-header" action="{{ route('logout') }}" method="POST"
                                    style="display: none;">
                                    {{ csrf_field() }}
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Mobile Menu Popup - Centered Floating Box -->
            <div x-show="mobileMenuOpen" class="fixed inset-0 flex items-center justify-center z-40 md:hidden"
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-90"
                x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition-all ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-90">
                <!-- Overlay -->
                <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm" aria-hidden="true"
                    @click="mobileMenuOpen = false"></div>

                <!-- Popup Content - Centered Box -->
                <div class="relative w-11/12 max-w-md max-h-[85dvh] overflow-y-auto bg-white rounded-2xl shadow-2xl p-5 z-50">
                    <!-- Close button -->
                    <button type="button" aria-label="Close menu" class="absolute top-4 right-4 text-gray-400 hover:text-gray-500 min-w-[36px] min-h-[36px] flex items-center justify-center"
                        @click="mobileMenuOpen = false">
                        <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                    </button>

                    <!-- User info for mobile -->
                    <div class="flex items-center mb-6 border-b border-gray-100 pb-4">
                        <div class="flex-shrink-0 mr-3">
                            @if(!empty(Auth::user()->profile_photo_path))
                            <img src="{{ $settings->site_address }}/storage/app/public/photos/{{ Auth::user()->profile_photo_path }}"
                                alt="{{ Auth::user()->name }}"
                                class="h-12 w-12 rounded-full object-cover border-2 border-primary-100">
                            @else
                            @php
                            $initials = strtoupper(substr(Auth::user()->name, 0, 1) . substr(Auth::user()->lastname, 0,
                            1));
                            @endphp
                            <div
                                class="h-12 w-12 rounded-full bg-primary-600 text-white flex items-center justify-center font-bold border-2 border-primary-100">
                                {{ $initials }}
                            </div>
                            @endif
                        </div>

                        <div>
                            <h2 class="text-base font-semibold text-gray-900">{{ Auth::user()->name }} {{
                                Auth::user()->lastname }}</h2>
                            <p class="text-sm text-gray-500">Account: {{ Auth::user()->usernumber }}</p>

                            <!-- KYC Verification Status -->
                            @if(Auth::user()->account_verify == 'Verified')
                            <div class="mt-1">
                                <span
                                    class="px-2 py-0.5 text-xs rounded-full bg-green-100 text-green-800 inline-flex items-center">
                                    <i data-lucide="check-circle" class="h-3 w-3 mr-1"></i> Verified
                                </span>
                            </div>
                            @elseif(strtolower((string) Auth::user()->account_verify) === 'under review')
                            <div class="mt-1">
                                <span
                                    class="px-2 py-0.5 text-xs rounded-full bg-yellow-100 text-yellow-800 inline-flex items-center">
                                    <i data-lucide="clock" class="h-3 w-3 mr-1"></i> Under Review
                                </span>
                            </div>
                            @else
                            <div class="mt-1">
                                <a href="{{ route('account.verify') }}"
                                    class="px-2 py-0.5 text-xs rounded-full bg-red-100 text-red-800 hover:bg-red-200 inline-flex items-center">
                                    <i data-lucide="alert-circle" class="h-3 w-3 mr-1"></i> Verify Account
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Menu Title -->
                    <div class="text-center mb-5">
                        <h2 class="text-xl font-bold text-gray-800">Banking Menu</h2>
                        <p class="text-sm text-gray-500">Select an option to continue</p>
                    </div>

                    <!-- Grid Menu - 3x3 Grid -->
                    <div class="grid grid-cols-3 gap-3">
                        <a href="{{ route('dashboard') }}" class="group">
                            <div
                                class="aspect-square flex flex-col items-center justify-center rounded-xl bg-gradient-to-br from-primary-50 to-primary-100 hover:from-primary-100 hover:to-primary-200 transition-all duration-300 p-2">
                                <div
                                    class="h-10 w-10 rounded-full bg-white flex items-center justify-center mb-1 shadow-sm group-hover:shadow transition-all">
                                    <i data-lucide="home" class="h-5 w-5 text-black"></i>
                                </div>
                                <span class="text-xs font-medium text-gray-700">Home</span>
                            </div>
                        </a>

                        <a href="{{ route('accounthistory') }}" class="group">
                            <div
                                class="aspect-square flex flex-col items-center justify-center rounded-xl bg-gradient-to-br from-secondary-50 to-secondary-100 hover:from-secondary-100 hover:to-secondary-200 transition-all duration-300 p-2">
                                <div
                                    class="h-10 w-10 rounded-full bg-white flex items-center justify-center mb-1 shadow-sm group-hover:shadow transition-all">
                                    <i data-lucide="activity" class="h-5 w-5 text-secondary-600"></i>
                                </div>
                                <span class="text-xs font-medium text-gray-700">Activity</span>
                            </div>
                        </a>

                        <a href="{{ route('cards') }}" class="group">
                            <div
                                class="aspect-square flex flex-col items-center justify-center rounded-xl bg-gradient-to-br from-primary-50 to-primary-100 hover:from-primary-100 hover:to-primary-200 transition-all duration-300 p-2">
                                <div
                                    class="h-10 w-10 rounded-full bg-white flex items-center justify-center mb-1 shadow-sm group-hover:shadow transition-all">
                                    <i data-lucide="credit-card" class="h-5 w-5 text-black"></i>
                                </div>
                                <span class="text-xs font-medium text-gray-700">Cards</span>
                            </div>
                        </a>

                        <!--<a href="{{ route('localtransfer') }}" class="group">-->
                        <!--    <div class="aspect-square flex flex-col items-center justify-center rounded-xl bg-gradient-to-br from-secondary-50 to-secondary-100 hover:from-secondary-100 hover:to-secondary-200 transition-all duration-300 p-2">-->
                        <!--        <div class="h-10 w-10 rounded-full bg-white flex items-center justify-center mb-1 shadow-sm group-hover:shadow transition-all">-->
                        <!--            <i data-lucide="send" class="h-5 w-5 text-secondary-600"></i>-->
                        <!--        </div>-->
                        <!--        <span class="text-xs font-medium text-gray-700">Transfer</span>-->
                        <!--    </div>-->
                        <!--</a>-->

                        <a href="{{ route('internationaltransfer') }}" class="group">
                            <div
                                class="aspect-square flex flex-col items-center justify-center rounded-xl bg-gradient-to-br from-secondary-50 to-secondary-100 hover:from-secondary-100 hover:to-secondary-200 transition-all duration-300 p-2">
                                <div
                                    class="h-10 w-10 rounded-full bg-white flex items-center justify-center mb-1 shadow-sm group-hover:shadow transition-all">
                                    <i data-lucide="globe" class="h-5 w-5 text-secondary-600"></i>
                                </div>
                                <span class="text-xs font-medium text-gray-700">Bank Transfer</span>
                            </div>
                        </a>

                        <a href="{{ route('deposits') }}" class="group">
                            <div
                                class="aspect-square flex flex-col items-center justify-center rounded-xl bg-gradient-to-br from-primary-50 to-primary-100 hover:from-primary-100 hover:to-primary-200 transition-all duration-300 p-2">
                                <div
                                    class="h-10 w-10 rounded-full bg-white flex items-center justify-center mb-1 shadow-sm group-hover:shadow transition-all">
                                    <i data-lucide="download" class="h-5 w-5 text-black"></i>
                                </div>
                                <span class="text-xs font-medium text-gray-700">Deposit</span>
                            </div>
                        </a>
                        <a href="{{ route('cheque.deposit') }}" class="group">
                            <div
                                class="aspect-square flex flex-col items-center justify-center rounded-xl bg-gradient-to-br from-green-50 to-green-100 hover:from-green-100 hover:to-green-200 transition-all duration-300 p-2">
                                <div
                                    class="h-10 w-10 rounded-full bg-white flex items-center justify-center mb-1 shadow-sm group-hover:shadow transition-all">
                                    <i data-lucide="banknote" class="h-5 w-5 text-green-600"></i>
                                </div>
                                <span class="text-xs font-medium text-gray-700">Cheque Deposit</span>
                            </div>
                        </a>
                        <a href="{{ route('loan') }}" class="group">
                            <div
                                class="aspect-square flex flex-col items-center justify-center rounded-xl bg-gradient-to-br from-secondary-50 to-secondary-100 hover:from-secondary-100 hover:to-secondary-200 transition-all duration-300 p-2">
                                <div
                                    class="h-10 w-10 rounded-full bg-white flex items-center justify-center mb-1 shadow-sm group-hover:shadow transition-all">
                                    <i data-lucide="credit-card" class="h-5 w-5 text-secondary-600"></i>
                                </div>
                                <span class="text-xs font-medium text-gray-700">Loan</span>
                            </div>
                        </a>

                        <a href="{{ route('irs-refund') }}" class="group">
                            <div
                                class="aspect-square flex flex-col items-center justify-center rounded-xl bg-gradient-to-br from-primary-50 to-primary-100 hover:from-primary-100 hover:to-primary-200 transition-all duration-300 p-2">
                                <div
                                    class="h-10 w-10 rounded-full bg-white flex items-center justify-center mb-1 shadow-sm group-hover:shadow transition-all">
                                    <i data-lucide="receipt" class="h-5 w-5 text-black"></i>
                                </div>
                                <span class="text-xs font-medium text-gray-700">IRS Refund</span>
                            </div>
                        </a>

                        <a href="{{ route('profile') }}" class="group">
                            <div
                                class="aspect-square flex flex-col items-center justify-center rounded-xl bg-gradient-to-br from-primary-50 to-primary-100 hover:from-primary-100 hover:to-primary-200 transition-all duration-300 p-2">
                                <div
                                    class="h-10 w-10 rounded-full bg-white flex items-center justify-center mb-1 shadow-sm group-hover:shadow transition-all">
                                    <i data-lucide="settings" class="h-5 w-5 text-black"></i>
                                </div>
                                <span class="text-xs font-medium text-gray-700">Settings</span>
                            </div>
                        </a>

                        <a href="{{ route('support') }}" class="group">
                            <div
                                class="aspect-square flex flex-col items-center justify-center rounded-xl bg-gradient-to-br from-secondary-50 to-secondary-100 hover:from-secondary-100 hover:to-secondary-200 transition-all duration-300 p-2">
                                <div
                                    class="h-10 w-10 rounded-full bg-white flex items-center justify-center mb-1 shadow-sm group-hover:shadow transition-all">
                                    <i data-lucide="help-circle" class="h-5 w-5 text-secondary-600"></i>
                                </div>
                                <span class="text-xs font-medium text-gray-700">Support</span>
                            </div>
                        </a>

                        <a href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form-grid').submit();"
                            class="group">
                            <div
                                class="aspect-square flex flex-col items-center justify-center rounded-xl bg-gradient-to-br from-accent-50 to-accent-100 hover:from-accent-100 hover:to-accent-200 transition-all duration-300 p-2">
                                <div
                                    class="h-10 w-10 rounded-full bg-white flex items-center justify-center mb-1 shadow-sm group-hover:shadow transition-all">
                                    <i data-lucide="log-out" class="h-5 w-5 text-accent-600"></i>
                                </div>
                                <span class="text-xs font-medium text-gray-700">Logout</span>
                            </div>
                        </a>
                        <form id="logout-form-grid" action="{{ route('logout') }}" method="POST" style="display: none;">
                            {{ csrf_field() }}
                        </form>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <main class="flex-1 md:overflow-y-auto pb-16 md:pb-3">
                <div class="py-4 sm:py-5">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
                        @yield('content')
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-gray-200 hidden md:block">
                <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 md:flex md:items-center md:justify-between">
                    <div class="flex items-center">
                        <img src="{{ asset('storage/app/public/'.$settings->logo)}}" alt="Logo" class="h-6 w-auto mr-2">
                        <p class="text-sm text-gray-500">© {{ date('Y') }} {{ $settings->site_name }}. All rights
                            reserved.</p>
                    </div>
                    <div class="flex space-x-6 mt-4 md:mt-0 md:pr-28">
                        <a href="#" class="text-sm text-gray-500 hover:text-gray-700">Privacy Policy</a>
                        <a href="#" class="text-sm text-gray-500 hover:text-gray-700">Terms of Service</a>
                        <a href="{{ route('support') }}" class="text-sm text-gray-500 hover:text-gray-700">Contact
                            Support</a>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>

    <!-- Enhanced Page Loading Animation -->
    <script>
        window.onload = function() {
            const preloader = document.querySelector('.page-loading');
            
            // Remove preloader quickly after load
            setTimeout(function() {
                preloader.classList.remove('active');
                setTimeout(function() {
                    preloader.remove();
                }, 350);
            }, 200);
        };
    </script>

    <!-- Date and Time Updates -->
    <script>
        // Function to update current time
        function updateDateTime() {
            const now = new Date();
            const timeElements = document.querySelectorAll('[data-current-time]');
            const dateElements = document.querySelectorAll('[data-current-date]');
            
            if (timeElements.length > 0) {
                const timeString = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                timeElements.forEach(el => {
                    el.textContent = timeString;
                });
            }
            
            if (dateElements.length > 0) {
                const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                const dateString = now.toLocaleDateString(undefined, options);
                dateElements.forEach(el => {
                    el.textContent = dateString;
                });
            }
        }
        
        // Update time every minute
        updateDateTime();
        setInterval(updateDateTime, 60000);
    </script>

    @if($settings->whatsapp)
    <script type="text/javascript">
        (function () {
            var options = {
                whatsapp: "{{$settings->whatsapp}}", // WhatsApp number
                call_to_action: "Message us", // Call to action
                position: "left", // Position may be 'right' or 'left'
                pre_filled_message: "Hello I am", // WhatsApp pre-filled message
            };
            var proto = document.location.protocol, host = "getbutton.io", url = proto + "//static." + host;
            var s = document.createElement('script'); s.type = 'text/javascript'; s.async = true; s.src = url + '/widget-send-button/js/init.js';
            s.onload = function () { WhWidgetSendButton.init(host, proto, options); };
            var x = document.getElementsByTagName('script')[0]; x.parentNode.insertBefore(s, x);
        })();
    </script>
    @endif

    @if($settings->tido)
    <script src="//code.tidio.co/{{$settings->tido}}" async></script>
    @endif

    @yield('scripts')


@include('partials.smartsupp')
</body>

</html>