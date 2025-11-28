<x-guest-layout>
    <div class="alert alert-info mb-3" role="alert">
        <i class="fas fa-info-circle me-2"></i>
        Forgot your password? No problem. Just let us know your email address and we will email you a password reset link.
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-3 alert alert-success" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="needs-validation" novalidate>
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <div class="input-group has-validation">
                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-3">
            <i class="fas fa-envelope-open-text me-2"></i>Send Password Reset Link
        </button>

        <div class="text-center">
            <small>Remember your password? <a href="{{ route('login') }}" class="text-decoration-none">Login here</a></small>
        </div>
    </form>
</x-guest-layout>
