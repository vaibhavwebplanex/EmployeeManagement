<x-guest-layout>

    <div class="auth-heading">Welcome Back!</div>

    <p class="auth-subheading">
        Sign in to continue to your Employee Management account.
    </p>

    <!-- Session Status -->
    @if (session('status'))
        <div class="alert alert-success py-2">
            {{ session('status') }}
        </div>
    @endif

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="alert alert-danger py-2">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="mb-4">

            <label for="email" class="form-label">
                Email Address
            </label>

            <div class="auth-input-icon">
                <i class="bi bi-envelope"></i>

                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control"
                    placeholder="Enter your email address"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                >
            </div>

        </div>

        <!-- Password -->
        <div class="mb-3">

            <label for="password" class="form-label">
                Password
            </label>

            <div class="auth-input-icon password-field">

                <i class="bi bi-lock"></i>

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                >

                <button type="button" class="password-toggle" onclick="togglePassword()">
                    <i class="bi bi-eye" id="passwordIcon"></i>
                </button>

            </div>

        </div>

        <!-- Remember & Forgot Password -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

            <div class="form-check">

                <input
                    type="checkbox"
                    name="remember"
                    id="remember"
                    class="form-check-input"
                >

                <label class="form-check-label" for="remember">
                    Remember me
                </label>

            </div>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="auth-link">
                    Forgot Password?
                </a>
            @endif

        </div>

        <!-- Login Button -->
        <button type="submit" class="auth-btn">
            <i class="bi bi-box-arrow-in-right me-2"></i>
            Sign In
        </button>

    </form>

    <!-- Register Link -->
    <div class="text-center mt-4 auth-register-text">

        Don't have an account?

        <a href="{{ route('register') }}" class="auth-link">
            Create Account
        </a>

    </div>

    <style>
        .auth-input-icon {
            position: relative;
        }

        .auth-input-icon > i:first-child {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 17px;
            z-index: 2;
        }

        .auth-input-icon .form-control {
            padding-left: 43px;
        }

        .password-field .form-control {
            padding-right: 45px;
        }

        .password-field .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 3;
            border: none;
            background: transparent;
            color: #64748b;
            cursor: pointer;
        }

        .auth-form-section .form-check-input {
            cursor: pointer;
        }

        .auth-form-section .form-check-input:checked {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        .auth-form-section .form-check-label {
            font-size: 14px;
            color: #64748b;
            cursor: pointer;
        }

        .auth-register-text {
            font-size: 14px;
            color: #64748b;
        }

        .auth-form-section .alert {
            font-size: 13px;
            border-radius: 9px;
        }
    </style>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordIcon = document.getElementById('passwordIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.classList.remove('bi-eye');
                passwordIcon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                passwordIcon.classList.remove('bi-eye-slash');
                passwordIcon.classList.add('bi-eye');
            }
        }
    </script>

</x-guest-layout>