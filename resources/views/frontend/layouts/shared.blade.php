{{-- resources/views/frontend/layouts/shared.blade.php --}}

@extends('frontend.layouts.app')

@section('auth-background')
    <div class="architecture-background">
        <div class="architecture-grid"></div>

        <div class="architecture-glow architecture-glow-one"></div>
        <div class="architecture-glow architecture-glow-two"></div>

        <div class="architecture-icon-layer" id="architectureIconLayer"></div>
    </div>
@endsection

@section('content')
    <div class="@yield('auth-page-class', 'architect-login-page')">

        <main class="@yield('auth-wrapper-class', 'login-wrapper')">

            <div class="@yield('auth-card-class', 'login-glass auth-layout-card')" id="sliderContainer">

                {{-- Shared Company Information --}}
                @include('auth.custom_login_page.left')

                {{-- Page-Specific Authentication Panel --}}
                @yield('auth-right-panel')

                {{-- Optional Company Information Switcher --}}
                @hasSection('auth-switch')
                    @include('auth.custom_login_page.switch')
                @endif

            </div>

        </main>

        {{-- Shared Footer --}}
        @include('auth.shared.footer')

    </div>

    {{-- Page-Specific Additional Content --}}
    @yield('auth-extra')

    {{-- Shared Authentication Styles --}}
    @stack('auth-styles')

    {{-- Shared Authentication JavaScript --}}
    <script src="{{ asset('js/frontend/auth/auth_shared.js') }}"></script>

    {{-- Animated Background and Architecture Icons --}}
    <script src="{{ asset('js/frontend/login_page/login_background.js') }}"></script>

    {{-- Authentication Interactions --}}
    <script src="{{ asset('js/frontend/login_page/login_interactions.js') }}"></script>

    {{-- Page-Specific Scripts --}}
    @stack('auth-scripts')
@endsection
