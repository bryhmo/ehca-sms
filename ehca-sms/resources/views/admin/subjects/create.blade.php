@extends('layouts.app')

@section('title', 'Create Subject')

@section('content')
<div class="max-w-lg space-y-6">
    <div>
        <x-breadcrumb :items="[
            ['label' => 'Admin', 'url' => route('admin.index')],
            ['label' => 'Subjects', 'url' => route('admin.subjects.index')],
            ['label' => 'Create'],
        ]" />
        <h1 class="mt-2 text-2xl font-bold text-gray-900">Create Subject</h1>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form method="POST" action="{{ route('admin.subjects.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                    Subject Name <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       placeholder="e.g. English Language"
                       class="w-full px-4 py-2 border @error('name') border-red-400 @else border-gray-300 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="code" class="block text-sm font-medium text-gray-700 mb-1">
                    Subject Code <span class="text-red-500">*</span>
                </label>
                <input type="text" id="code" name="code" value="{{ old('code') }}"
                       placeholder="e.g. ENG"
                       class="w-full px-4 py-2 border @error('code') border-red-400 @else border-gray-300 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 uppercase"
                       style="text-transform: uppercase">
                @error('code')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Max 10 characters. Will be stored in uppercase.</p>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-5 py-2 bg-blue-700 text-white text-sm font-medium rounded-lg hover:bg-blue-800 transition-colors">
                    Create Subject
                </button>
                <a href="{{ route('admin.subjects.index') }}"
                   class="px-5 py-2 text-sm font-medium text-gray-600 hover:text-gray-800 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
