<x-guest-layout>
    <div class="alert alert-info mb-3" role="alert">
        <i class="fas fa-info-circle me-2"></i>
        Thanks for signing up! Please verify your email address by clicking the link we just sent you. If you didn't receive it, we'll gladly send another.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            A new verification link has been sent to your email address.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-grid gap-2">
        <form method="POST" action="{{ route('verification.send') }}" class="mb-3">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-envelope me-2"></i>Resend Verification Email
            </button>
        </form>
    </div>

    <hr>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-danger w-100">
            <i class="fas fa-sign-out-alt me-2"></i>Log Out
        </button>
    </form>
</x-guest-layout>
</x-guest-layout>
