@extends('layouts.auth')

@section('title', 'Verify Email')

@section('content')
    <h2 class="text-xl font-bold text-gray-800 mb-1">Verify Your Email</h2>

    @if(session('status') == 'verification-link-sent')
        <x-alert type="success" message="A new verification link has been sent to your email address." class="mb-4" />
    @endif

    <p class="text-sm text-gray-600 mb-6">
        Thanks for signing up! Before getting started, please verify your email address by clicking the link we just sent you.
        If you didn't receive the email, we'll gladly send you another.
    </p>

    <div class="flex flex-col gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit"
                    class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2.5 px-4 rounded-lg text-sm transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full bg-white hover:bg-gray-50 text-gray-700 font-semibold py-2.5 px-4 rounded-lg text-sm border border-gray-300 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2">
                Sign Out
            </button>
        </form>
    </div>
@endsection
