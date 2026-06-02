@extends('layouts.auth')

@section('title', 'Sign In')

@section('content')
    <div class="form-header">
        <h2>Welcome Back!</h2>
        <p>Sign in to access your account and continue your journey</p>
    </div>

    <!-- Session Status -->
    @if(session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    <!-- Validation Errors -->
    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <p style="margin: 0.25rem 0;">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" x-data="{ showPassword: false }">
        @csrf

        <!-- Email -->
        <div class="form-group">
            <label for="email" class="form-label">
                Email Address
            </label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="username"
                   class="form-input @error('email') error @enderror"
                   placeholder="your.email@ehca.edu.ng">
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="form-label">
                Password
            </label>
            <div style="position: relative;">
                <input id="password"
                       :type="showPassword ? 'text' : 'password'"
                       name="password"
                       required
                       autocomplete="current-password"
                       class="form-input @error('password') error @enderror"
                       placeholder="Enter your password">
                <button type="button"
                        @click="showPassword = !showPassword"
                        class="password-toggle"
                        aria-label="Toggle password visibility">
                    <svg x-show="!showPassword" style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg x-show="showPassword" style="width: 20px; height: 20px; display: none;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Remember Me + Forgot Password -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <div class="checkbox-container">
                <input type="checkbox"
                       name="remember"
                       id="remember_me">
                <label for="remember_me">Remember me</label>
            </div>

            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="link">
                    Forgot password?
                </a>
            @endif
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn-primary">
            Sign In to Your Account
        </button>

        <!-- Additional Links -->
        <div style="margin-top: 1.5rem; text-align: center; padding-top: 1.5rem; border-top: 1px solid #e0e0e0;">
            <p style="font-size: 0.875rem; color: #666;">
                Need help? Contact 
                <a href="mailto:support@ehca.edu.ng" class="link">support@ehca.edu.ng</a>
            </p>
        </div>
    </form>

    <!-- Back to Home -->
    <div style="margin-top: 2rem; text-align: center;">
        <a href="{{ route('home') }}" class="link" style="display: inline-flex; align-items: center; gap: 0.5rem;">
            <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Homepage
        </a>
    </div>
@endsection
