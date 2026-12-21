<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @php
        $seo = \App\Models\SeoSetting::first();
        $settings = \App\Models\FrontendSetting::first();
    @endphp

    <link rel="icon" type="image/png" href="{{ asset('uploads/images/icon.png') }}">

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="{{ $seo->meta_description ?? 'TechnoTech Engineering Ltd.' }}">
    <meta name="keywords" content="{{ $seo->meta_keywords ?? 'engineering, technology, bangladesh' }}">
    <meta name="author" content="TechnoTech">

    <!-- OpenGraph -->
    <meta property="og:title" content="{{ $seo->og_title ?? config('app.name') }}">
    <meta property="og:image" content="{{ asset($seo->og_image ?? 'uploads/default-seo.png') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <!-- CSRF -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="settings-update-url" content="{{ route('settings.update') }}">
    <title>
        @yield('title', config('app.name'))
    </title>

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- AOS -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Vite (ONLY JS ENTRY POINT) -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/frontend/custom_layout/back_to_top/button.css') }}">
    {{-- TOP BAR CSS START --}}
    {{-- DESIGN 1 --}}
    <link rel="stylesheet" href="{{ asset('css/frontend/custom_layout/topbar/topbar-links.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/custom_layout/topbar/topbar-buttons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/custom_layout/topbar/topbar-social.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/custom_layout/topbar/topbar-modal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/custom_layout/topbar/topbar-effects.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/custom_layout/topbar/topbar-google-translate.css') }}">
    {{-- TOP BAR CSS END --}}
    <link rel="stylesheet" href="{{ asset('css/frontend/custom_layout/setting_button/button.css') }}">
    {{--  About Section CSS Start --}}
    {{-- Design 1 --}}
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/about_layout/about-layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/about_layout/about-title.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/about_layout/about-content.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/about_layout/about-images.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/about_layout/about-animation.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/about_layout/about-responsive.css') }}">
    {{-- Design 2 --}}
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/about_layout/custom_about_2.css') }}">
    {{-- Design 3 --}}
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/about_layout/custom_about_3.css') }}">
    {{--  About Section CSS End --}}
    {{-- Services Section CSS Start --}}
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/service_layout/service-section.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/service_layout/service-content.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/service_layout/service-card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/service_layout/service-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/service_layout/service-effects.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/service_layout/service-responsive.css') }}">
    {{-- Services Section CSS End --}}
    {{-- Login Page CSS Start --}}
    {{-- Login Foundation Part --}}
    <link rel="stylesheet" href="{{ asset('css/backend/auth_page/login_page/foundation_part/login_variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/auth_page/login_page/foundation_part/login_layout.css') }}">
    {{-- Login Components Part --}}
    {{-- Brand Part --}}
    <link rel="stylesheet"
        href="{{ asset('css/backend/auth_page/login_page/components_part/brand_part/login_brand.css') }}">
    {{-- Login Panel Part --}}
    <link rel="stylesheet" href="{{ asset('css/backend/auth_page/login_page/panel_part/login_panel_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/auth_page/login_page/panel_part/login_panel_services.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/auth_page/login_page/panel_part/login_panel_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/auth_page/login_page/panel_part/login_panels.css') }}">
    {{-- Footer Part --}}
    <link rel="stylesheet"
        href="{{ asset('css/backend/auth_page/login_page/components_part/footer_part/login_footer.css') }}">
    {{-- Login panel switcher --}}
    <link rel="stylesheet"
        href="{{ asset('css/backend/auth_page/login_page/login_switcher_part/login_switcher.css') }}">
    {{-- Problem Modal CSS Start --}}
    <link rel="stylesheet" href="{{ asset('css/frontend/login/problem_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/login/problem_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/login/problem_preview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/login/problem_resp.css') }}">
    {{-- Problem Modal CSS End --}}
    {{-- Dev Timer CSS Start --}}
    <link rel="stylesheet" href="{{ asset('css/frontend/custom_layout/developer_timer/timer_remain_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/custom_layout/developer_timer/timer_remain_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/custom_layout/developer_timer/timer_remain_countdown.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/custom_layout/developer_timer/timer_remain_footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/custom_layout/developer_timer/timer_remain_responsive.css') }}">
    {{-- Dev Timer CSS End --}}
    @if (request()->routeIs(['login']))
        <link rel="stylesheet" href="{{ asset('css/backend/auth_page/login_page/login_background.css') }}">
        <link rel="stylesheet" href="{{ asset('css/backend/auth_page/login_page/form_part/login_forms.css') }}">
        {{-- Responsive styles --}}
        <link rel="stylesheet"
            href="{{ asset('css/backend/auth_page/login_page/resp_part/login_responsive_tablet.css') }}">
        <link rel="stylesheet"
            href="{{ asset('css/backend/auth_page/login_page/resp_part/login_responsive_mobile.css') }}">
        <link rel="stylesheet"
            href="{{ asset('css/backend/auth_page/login_page/resp_part/login_responsive_small.css') }}">
        <link rel="stylesheet"
            href="{{ asset('css/backend/auth_page/login_page/resp_part/login_responsive_tiny.css') }}">
    @endif
    {{-- Login Page CSS End --}}
    {{-- Register Page CSS Start --}}
    @if (request()->routeIs(['register']))
        <link rel="stylesheet" href="{{ asset('css/backend/auth_page/reg_page/reg_layout.css') }}">
        <link rel="stylesheet" href="{{ asset('css/backend/auth_page/reg_page/reg_form.css') }}">
        <link rel="stylesheet" href="{{ asset('css/backend/auth_page/reg_page/reg_responsive.css') }}">
    @endif
    {{-- Register Page CSS End --}}
</head>

<body>
    <div id="app">
        <!-- Scroll Progress -->
        <div id="scrollProgress"></div>
        <!-- Google Translate -->
        @if (!request()->routeIs(['login', 'register', 'password.*']))
            <div id="google_translate_element"></div>

            <script>
                function googleTranslateElementInit() {
                    new google.translate.TranslateElement({
                        pageLanguage: 'en',
                        includedLanguages: 'en,bn',
                        autoDisplay: false
                    }, 'google_translate_element');
                }
            </script>

            <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
        @endif

        <!-- MAIN CONTENT -->
        <main>
            @yield('content')
        </main>

        <!-- MODALS -->
        @include('frontend.components.timer_remaining_modal')
        @include('frontend.components.quote_modal')
        @include('frontend.components.location_modal_t')
        @include('frontend.components.phone_modal_t')
        @include('frontend.components.email_modal_footer')
        @include('frontend.components.phone_modal_footer')
        @include('frontend.components.location_modal_footer')
        @include('backend.global_modal.image-zoom')

        @if (!request()->routeIs(['login', 'register', 'password.*']))
            @include('frontend.components.setting_float_modal')
        @endif
    </div>

    <!-- BACK TO TOP -->
    <button id="backToTop" class="back-to-top">
        <i class="bi bi-arrow-up"></i>
    </button>

    <!-- External JS only -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Global JS Data -->
    <script>
        window.appData = {
            success: @json(session('success')),
            errors: @json($errors->all())
        };

        window.appSettings = @json($settings ?? null);
    </script>
    <!-- Google Translate -->

    {{-- Developer Timer --}}
    <script src="{{ asset('js/backend/developer_timer/timer_remain_format.js') }}"></script>
    <script src="{{ asset('js/backend/developer_timer/timer_remain_template.js') }}"></script>
    <script src="{{ asset('js/backend/developer_timer/timer_remain_countdown.js') }}"></script>
    <script src="{{ asset('js/backend/developer_timer/timer_remain_init.js') }}"></script>
</body>

</html>
