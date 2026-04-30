@extends('layouts.app')

@push('styles')
<style>
    .auth-card {
        max-width: 440px;
        margin: 2rem auto;
        border-radius: 20px;
        border: none;
    }
    .auth-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px 20px 0 0;
        padding: 2.5rem 2rem;
        color: white;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .auth-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 60%);
    }
    .auth-header i {
        position: relative;
        z-index: 1;
    }
    .auth-body {
        padding: 2rem;
    }
    .form-label {
        font-weight: 600;
        color: #374151;
        font-size: 0.9rem;
    }
    .btn-register {
        width: 100%;
        padding: 0.875rem;
        font-size: 1rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.35);
    }
    .btn-register:hover {
        background: linear-gradient(135deg, #5a6fd6 0%, #6a4190 100%);
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.45);
    }
    .divider {
        display: flex;
        align-items: center;
        text-align: center;
        margin: 1.5rem 0;
    }
    .divider::before, .divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #e5e7eb;
    }
    .divider span {
        padding: 0 12px;
        color: #94a3b8;
        font-size: 0.875rem;
    }
    .brand-icon {
        width: 64px;
        height: 64px;
        background: rgba(255,255,255,0.2);
        border-radius: 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }
    .brand-icon i {
        font-size: 2rem;
    }
    .link-primary {
        color: #4f46e5;
        font-weight: 600;
    }
    .link-primary:hover {
        color: #4338ca;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card auth-card shadow-lg">
                <div class="auth-header">
                    <div class="brand-icon">
                        <i class="bi bi-kanban"></i>
                    </div>
                    <h3 class="mb-1 fw-bold">Create Account</h3>
                    <p class="mb-0 opacity-75">Join us and start managing tasks</p>
                </div>
                <div class="auth-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="name" class="form-label">Full Name</label>
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                   name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                                   placeholder="John Doe">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label">Email Address</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                   name="email" value="{{ old('email') }}" required autocomplete="email"
                                   placeholder="you@example.com">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                                   name="password" required autocomplete="new-password" placeholder="Create a password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password-confirm" class="form-label">Confirm Password</label>
                            <input id="password-confirm" type="password" class="form-control"
                                   name="password_confirmation" required autocomplete="new-password" placeholder="Confirm your password">
                        </div>

                        <button type="submit" class="btn btn-primary btn-register text-white">
                            <i class="bi bi-person-plus me-2"></i>Create Account
                        </button>

                        <div class="divider">
                            <span>or</span>
                        </div>

                        <div class="text-center">
                            <p class="text-muted mb-0">Already have an account?
                                <a href="{{ route('login') }}" class="link-primary text-decoration-none">Sign In</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection