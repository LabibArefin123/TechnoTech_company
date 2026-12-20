@extends('frontend.layouts.app')

@section('title', 'Secure Login | TechnoTech Engineering Ltd')

@section('content')

    <div class="architect-login-page">

        {{-- Architectural animated background --}}
        <div class="architecture-background">
            <div class="architecture-grid"></div>
            <div class="architecture-glow architecture-glow-one"></div>
            <div class="architecture-glow architecture-glow-two"></div>
            <div class="architecture-icon-layer" id="architectureIconLayer"></div>
        </div>

        {{-- Main Login Container --}}
        <main class="login-wrapper">
            <div class="login-glass auth-layout-card" id="sliderContainer">

                @include('auth.custom_login_page.left')
                @include('auth.custom_login_page.right')
                @include('auth.custom_login_page.switch')

            </div>
        </main>

        {{-- Premium Application Footer --}}
        <footer class="login-footer">

            <span class="login-footer-copy">
                &copy; {{ date('Y') }} TechnoTech Engineering Ltd.
            </span>

            <span class="footer-divider" aria-hidden="true"></span>

            <span class="login-footer-tagline">
                Engineering Excellence Since 1995
            </span>

            <span class="footer-divider" aria-hidden="true"></span>

            <a href="https://labib.work/" class="login-footer-credit" target="_blank" rel="noopener noreferrer"
                aria-label="Designed and developed by Md. Labib Arefin">

                <span>Designed &amp; Developed by</span>
                <strong>Md. Labib Arefin</strong>

            </a>

        </footer>

    </div>

    {{-- System Problem Modal --}}
    @include('auth.custom_login_page.modal.problem')

    {{-- Login JS --}}
    <script src="{{ asset('js/frontend/login_page/login_background.js') }}"></script>
    <script src="{{ asset('js/frontend/login_page/login_interactions.js') }}"></script>

@endsection
