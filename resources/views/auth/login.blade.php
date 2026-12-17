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

            <div class="login-glass" id="sliderContainer">

                {{-- Left Company Information --}}
                @include('auth.custom_login_page.left')

                {{-- Right Login Form --}}
                @include('auth.custom_login_page.right')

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

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest"></script>

    {{-- Login CSS --}}
    <link rel="stylesheet" href="{{ asset('css/backend/auth_page/login_page/login_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/auth_page/login_page/login_background.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/auth_page/login_page/login_panel.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/auth_page/login_page/login_forms.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/auth_page/login_page/login_resp.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/login/problem_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/login/problem_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/login/problem_preview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/login/problem_resp.css') }}">

    {{-- Login JS --}}
    <script src="{{ asset('js/frontend/login_page/login_background.js') }}"></script>
    <script src="{{ asset('js/frontend/login_page/login_interactions.js') }}"></script>
@endsection
