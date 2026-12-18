@extends('frontend.layouts.app')

@section('title', 'Create Account | TechnoTech Engineering Ltd')

@section('content')

    <div class="architect-register-page">

        <div class="register-background">
            <div class="register-grid"></div>
            <div class="register-glow"></div>
        </div>

        <main class="register-wrapper">

            <div class="register-glass">

                {{-- Company information --}}
                @include('auth.custom_login_page.left')

                {{-- Registration form --}}
                <section class="register-panel">

                    <div class="register-panel-inner">

                        <div class="register-heading">

                            <div class="register-heading-icon">
                                <i data-lucide="user-round-plus"></i>
                            </div>

                            <div>
                                <span class="register-overline">NEW WORKSPACE ACCESS</span>
                                <h2>Create your <span>account.</span></h2>
                                <p>Complete the details below to request your account.</p>
                            </div>

                        </div>

                        <form method="POST" action="{{ route('register') }}" class="premium-register-form"
                            id="registerForm">

                            @csrf

                            <div class="register-form-grid">

                                {{-- Full Name --}}
                                <div class="register-field register-field-full">
                                    <label for="registerName">Full Name</label>

                                    <div class="register-input-wrapper">
                                        <i data-lucide="user-round"></i>

                                        <input type="text" id="registerName" name="name" value="{{ old('name') }}"
                                            placeholder="Enter your full name" autocomplete="name" required autofocus>
                                    </div>

                                    @error('name')
                                        <div class="register-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Phone --}}
                                <div class="register-field">
                                    <label for="registerPhone">Phone Number</label>

                                    <div class="register-input-wrapper">
                                        <i data-lucide="phone"></i>

                                        <input type="text" id="registerPhone" name="phone_1" value="{{ old('phone_1') }}"
                                            placeholder="Enter phone number" autocomplete="tel" required>
                                    </div>

                                    @error('phone_1')
                                        <div class="register-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Email --}}
                                <div class="register-field">
                                    <label for="registerEmail">Email Address</label>

                                    <div class="register-input-wrapper">
                                        <i data-lucide="mail"></i>

                                        <input type="email" id="registerEmail" name="email" value="{{ old('email') }}"
                                            placeholder="Enter email address" autocomplete="email" required>
                                    </div>

                                    @error('email')
                                        <div class="register-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Password --}}
                                <div class="register-field">
                                    <label for="registerPassword">Password</label>

                                    <div class="register-input-wrapper">
                                        <i data-lucide="lock-keyhole"></i>

                                        <input type="password" id="registerPassword" name="password"
                                            placeholder="Create a password" autocomplete="new-password" required>

                                        <button type="button" class="register-password-toggle"
                                            data-password-target="registerPassword" aria-label="Show password">
                                            <i data-lucide="eye"></i>
                                        </button>
                                    </div>

                                    @error('password')
                                        <div class="register-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Confirm Password --}}
                                <div class="register-field">
                                    <label for="registerPasswordConfirmation">
                                        Confirm Password
                                    </label>

                                    <div class="register-input-wrapper">
                                        <i data-lucide="shield-check"></i>

                                        <input type="password" id="registerPasswordConfirmation"
                                            name="password_confirmation" placeholder="Confirm your password"
                                            autocomplete="new-password" required>

                                        <button type="button" class="register-password-toggle"
                                            data-password-target="registerPasswordConfirmation" aria-label="Show password">
                                            <i data-lucide="eye"></i>
                                        </button>
                                    </div>

                                    @error('password_confirmation')
                                        <div class="register-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <div class="register-security-note">
                                <i data-lucide="shield-check"></i>
                                <span>Your information is handled securely.</span>
                            </div>

                            <button type="submit" class="premium-register-btn" id="registerSubmit">

                                <span>Create Account</span>
                                <i data-lucide="arrow-right"></i>

                            </button>

                            <div class="register-login-link">
                                Already have an account?
                                <a href="{{ route('login') }}">Sign in here</a>
                            </div>

                        </form>

                        {{-- Helpdesk --}}
                        <div class="register-helpdesk">
                            <span>NEED ASSISTANCE?</span>

                            <a href="tel:+8801776197999">
                                <i data-lucide="phone"></i>
                                (+88) 01776197999
                            </a>

                            <a href="mailto:mdlabibarefin@gmail.com">
                                <i data-lucide="mail"></i>
                                mdlabibarefin@gmail.com
                            </a>
                        </div>

                    </div>

                </section>

            </div>

        </main>

        <div class="register-footer">
            © {{ date('Y') }} TechnoTech Engineering Ltd.
            <span></span>
            Engineering Excellence Since 1995
        </div>

    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="{{ asset('css/backend/auth_page/login_page/login_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/auth_page/login_page/login_panel.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/auth_page/reg_page/reg_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/auth_page/reg_page/reg_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/auth_page/reg_page/reg_responsive.css') }}">
    <script src="{{ asset('js/frontend/register_page/reg_form.js') }}"></script>
@endsection
