@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
    <h2 class="text-xl font-bold text-gray-800 mb-1">Reset Password</h2>
    <p class="text-sm text-gray-500 mb-6">
        Enter your email address and we'll send you a link to reset your password.
    </p>

    @if(session('status'))
        <x-alert type="success" :message="session('status')" class="mb-4" />
    @endif

    @if($errors->any())
        <x-alert type="error" class="mb-4">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </x-alert>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-6">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-400 bg-red-50 @enderror"
                   placeholder="you@ehca.edu.ng">
        </div>

        <button type="submit"
                class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2.5 px-4 rounded-lg text-sm transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            Send Reset Link
        </button>

        <p class="text-center text-sm text-gray-500 mt-4">
            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-medium">Back to Sign In</a>
        </p>
    </form>
@endsection
