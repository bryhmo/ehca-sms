@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6">

        <!-- Page Header -->
        <div>
            <h1 class="text-2xl font-bold text-gray-800">My Profile</h1>
            <p class="text-sm text-gray-500 mt-1">Manage your account information</p>
        </div>

        <!-- Flash Messages -->
        @if(session('status') === 'profile-updated')
            <x-alert type="success" message="Profile updated successfully." />
        @endif
        @if(session('status') === 'password-updated')
            <x-alert type="success" message="Password updated successfully." />
        @endif

        <!-- ─── Profile Info Card ─────────────────────────────────────────── -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-start gap-4 mb-6">
                <!-- Avatar -->
                <div class="w-16 h-16 bg-blue-700 rounded-full flex items-center justify-center text-white font-bold text-2xl flex-shrink-0">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">{{ $user->name }}</h2>
                    <p class="text-sm text-gray-500">{{ $user->email }}</p>
                    <div class="flex items-center gap-2 mt-1">
                        <x-role-badge :role="$user->role?->value ?? $user->getRoleNames()->first()" />
                        @if($user->is_active)
                            <span class="inline-flex items-center gap-1 text-xs text-green-700 bg-green-50 border border-green-200 px-2 py-0.5 rounded-full">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                Active
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 text-xs text-red-700 bg-red-50 border border-red-200 px-2 py-0.5 rounded-full">
                                <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                                Inactive
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Account Details -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm border-t border-gray-100 pt-4">
                <div>
                    <p class="text-gray-500 text-xs uppercase tracking-wide font-medium">Last Login</p>
                    <p class="text-gray-800 mt-0.5">
                        {{ $user->last_login_at ? $user->last_login_at->format('d M Y, H:i') : 'Never' }}
                    </p>
                </div>
                <div>
                    <p class="text-gray-500 text-xs uppercase tracking-wide font-medium">Member Since</p>
                    <p class="text-gray-800 mt-0.5">{{ $user->created_at->format('d M Y') }}</p>
                </div>
                @if($user->staffProfile)
                    <div>
                        <p class="text-gray-500 text-xs uppercase tracking-wide font-medium">Staff ID</p>
                        <p class="text-gray-800 mt-0.5">{{ $user->staffProfile->staff_id }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-xs uppercase tracking-wide font-medium">Department</p>
                        <p class="text-gray-800 mt-0.5">{{ $user->staffProfile->department ?? '—' }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- ─── Update Profile Form ───────────────────────────────────────── -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-base font-semibold text-gray-800 mb-4">Update Profile Information</h3>

            @if($errors->has('name') || $errors->has('email'))
                <x-alert type="error" class="mb-4">
                    @foreach($errors->only(['name', 'email']) as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </x-alert>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-400 bg-red-50 @enderror">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-400 bg-red-50 @enderror">
                    </div>
                </div>

                <button type="submit"
                        class="bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2 px-6 rounded-lg text-sm transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Save Changes
                </button>
            </form>
        </div>

        <!-- ─── Change Password Section ──────────────────────────────────── -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-base font-semibold text-gray-800 mb-2">Password</h3>
            <p class="text-sm text-gray-500 mb-4">Keep your account secure with a strong password.</p>
            <a href="{{ route('password.change') }}"
               class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-700 font-semibold py-2 px-4 rounded-lg text-sm border border-gray-300 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                </svg>
                Change Password
            </a>
        </div>

        <!-- ─── Danger Zone ───────────────────────────────────────────────── -->
        <div class="bg-white rounded-xl shadow-sm border border-red-200 p-6">
            <h3 class="text-base font-semibold text-red-700 mb-2">Danger Zone</h3>
            <p class="text-sm text-gray-500 mb-4">
                Once you delete your account, all of its resources and data will be permanently deleted.
            </p>

            <div x-data="{ confirmDelete: false }">
                <button @click="confirmDelete = true"
                        class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg text-sm transition-colors focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                    Delete Account
                </button>

                <!-- Confirm Modal -->
                <div x-show="confirmDelete"
                     x-transition
                     class="fixed inset-0 bg-gray-900/50 flex items-center justify-center z-50 p-4"
                     style="display: none;">
                    <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6" @click.stop>
                        <h4 class="text-lg font-bold text-gray-800 mb-2">Delete Account?</h4>
                        <p class="text-sm text-gray-600 mb-4">
                            This action cannot be undone. Please enter your password to confirm.
                        </p>

                        @if($errors->userDeletion->any())
                            <x-alert type="error" class="mb-4">
                                @foreach($errors->userDeletion->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </x-alert>
                        @endif

                        <form method="POST" action="{{ route('profile.destroy') }}">
                            @csrf
                            @method('DELETE')
                            <div class="mb-4">
                                <label for="delete_password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                                <input id="delete_password" type="password" name="password" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-500"
                                       placeholder="••••••••">
                            </div>
                            <div class="flex gap-3">
                                <button type="submit"
                                        class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg text-sm transition-colors">
                                    Yes, Delete
                                </button>
                                <button type="button" @click="confirmDelete = false"
                                        class="bg-white hover:bg-gray-50 text-gray-700 font-semibold py-2 px-4 rounded-lg text-sm border border-gray-300 transition-colors">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
