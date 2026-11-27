<x-guest-layout>

    <div class="auth-heading">Create Account</div>

    <p class="auth-subheading">
        Create your account to get started with Employee Management.
    </p>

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

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-3">

            <label for="name" class="form-label">
                Full Name
            </label>

            <div class="auth-input-icon">

                <i class="bi bi-person"></i>

                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control"
                    placeholder="Enter your full name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                >

            </div>

        </div>

        <!-- Email -->
        <div class="mb-3">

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
                    placeholder="Create a password"
                    required
                    autocomplete="new-password"
                >

                <button type="button" class="password-toggle" onclick="togglePassword('password', 'passwordIcon')">
                    <i class="bi bi-eye" id="passwordIcon"></i>
                </button>

            </div>

        </div>

        <!-- Confirm Password -->
        <div class="mb-4">

            <label for="password_confirmation" class="form-label">
                Confirm Password
            </label>

            <div class="auth-input-icon password-field">

                <i class="bi bi-lock-fill"></i>

                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    class="form-control"
                    placeholder="Confirm your password"
                    required
                    autocomplete="new-password"
                >

                <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', 'confirmPasswordIcon')">
                    <i class="bi bi-eye" id="confirmPasswordIcon"></i>
                </button>

            </div>

        </div>

        <!-- Register Button -->
        <button type="submit" class="auth-btn">
            <i class="bi bi-person-plus me-2"></i>
            Create Account
        </button>

    </form>

    <!-- Login Link -->
    <div class="text-center mt-4 auth-register-text">

        Already have an account?

        <a href="{{ route('login') }}" class="auth-link">
            Sign In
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

        .auth-form-section .alert {
            font-size: 13px;
            border-radius: 9px;
        }

        .auth-register-text {
            font-size: 14px;
            color: #64748b;
        }
    </style>

    <script>
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const passwordIcon = document.getElementById(iconId);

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