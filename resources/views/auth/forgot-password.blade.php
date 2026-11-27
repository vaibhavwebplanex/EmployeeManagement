<x-guest-layout>

    <div class="auth-heading">Forgot Password?</div>

    <p class="auth-subheading">
        No worries! Enter your registered email address and we'll send you a link to reset your password.
    </p>

    <!-- Session Status -->
    @if (session('status'))
        <div class="alert alert-success py-2">
            <i class="bi bi-check-circle me-2"></i>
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

    <form method="POST" action="{{ route('password.email') }}">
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
                    placeholder="Enter your registered email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                >

            </div>

        </div>

        <!-- Submit Button -->
        <button type="submit" class="auth-btn">
            <i class="bi bi-send me-2"></i>
            Send Reset Link
        </button>

    </form>

    <!-- Back to Login -->
    <div class="text-center mt-4 auth-register-text">

        Remember your password?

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

        .auth-form-section .alert {
            font-size: 13px;
            border-radius: 9px;
        }

        .auth-register-text {
            font-size: 14px;
            color: #64748b;
        }
    </style>

</x-guest-layout>