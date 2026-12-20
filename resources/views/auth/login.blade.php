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

        {{-- Architectural footer --}}
        <div class="login-footer">
            <span>© {{ date('Y') }} TechnoTech Engineering Ltd.</span>
            <span class="footer-divider"></span>
            <span>Engineering Excellence Since 1995</span>
        </div>

    </div>

    {{-- System Problem Modal --}}
    @include('auth.custom_login_page.modal.problem')
    {{-- Login JS --}}
    <script src="{{ asset('js/frontend/login_page/login_background.js') }}"></script>
    <script src="{{ asset('js/frontend/login_page/login_interactions.js') }}"></script>
@endsection
