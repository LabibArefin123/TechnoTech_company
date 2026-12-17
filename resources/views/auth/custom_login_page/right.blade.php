<div class="login-panel">

    <div class="login-panel-inner">

        {{-- Login Top Label --}}
        <div class="login-security-label">
            <div class="security-indicator">
                <i data-lucide="lock-keyhole"></i>
            </div>

            <span>SECURE ACCESS PORTAL</span>

            <div class="security-status">
                <span></span>
                Protected
            </div>
        </div>

        {{-- Heading --}}
        <div class="login-heading">

            <span class="login-overline">WELCOME BACK</span>

            <h2>Sign in to your <span>workspace.</span></h2>

            <p>
                Access your engineering management platform
                with your account credentials.
            </p>

        </div>

        {{-- Authentication Form --}}
        <form method="POST" action="{{ route('login') }}" class="premium-login-form">

            @csrf

            {{-- Username / Email --}}
            <div class="login-field">

                <label for="login">
                    Email or Username
                </label>

                <div class="login-input-wrapper">

                    <i data-lucide="user-round"></i>

                    <input type="text" id="login" name="login" value="{{ old('login') }}"
                        placeholder="Enter your email or username" autocomplete="username" required autofocus
                        class="@error('login') is-invalid @enderror">

                </div>

            </div>

            {{-- Password --}}
            <div class="login-field">

                <div class="password-label-row">

                    <label for="password">Password</label>

                    <a href="{{ route('password.request') }}" class="forgot-password-link">
                        Forgot password?
                    </a>

                </div>

                <div class="login-input-wrapper">

                    <i data-lucide="key-round"></i>

                    <input type="password" id="password" name="password" placeholder="Enter your password"
                        autocomplete="current-password" required class="@error('login') is-invalid @enderror">

                    <button type="button" class="password-toggle" id="togglePassword" aria-label="Show password">
                        <i data-lucide="eye"></i>
                    </button>

                </div>

                {{-- Login Error --}}
                @error('login')
                    @unless (session('maintenance'))
                        <div class="login-error-message">
                            <i data-lucide="alert-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @endunless
                @enderror

            </div>

            {{-- Maintenance Message --}}
            @if (session('maintenance'))
                <div class="login-notification warning">
                    <i data-lucide="construction"></i>
                    <span>{{ session('maintenance') }}</span>
                </div>
            @endif

            {{-- Banned Message --}}
            @if (session('banned'))
                <div class="login-notification danger">
                    <i data-lucide="shield-alert"></i>
                    <span>{{ session('banned') }}</span>
                </div>
            @endif

            {{-- Login Button --}}
            <button type="submit" class="premium-login-btn">

                <span>Sign In to Dashboard</span>

                <i data-lucide="arrow-right"></i>

            </button>

            {{-- Security Information --}}
            <div class="login-security-note">

                <i data-lucide="shield-check"></i>

                <span>
                    Your credentials are encrypted and securely protected.
                </span>

            </div>

        </form>

        {{-- System Problem --}}

        {{-- System Problem Support --}}
        <div class="login-support">

            <div class="support-divider">
                <span></span>
                <small>NEED ASSISTANCE?</small>
                <span></span>
            </div>

            <p class="support-question">
                Having trouble with the system?
            </p>

            <button type="button" id="openProblemBtn" class="problem-report-link">
                <span class="problem-link-icon">
                    <i data-lucide="message-square-warning"></i>
                </span>

                <span class="problem-link-text">
                    <strong>Report a System Problem</strong>
                    <small>Click here to contact our technical team.</small>
                </span>

                <i data-lucide="arrow-up-right" class="problem-link-arrow"></i>
            </button>

        </div>


    </div>

</div>
