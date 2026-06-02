@extends('layouts.app')

@section('title', 'Edit Term')

@section('content')
<div class="max-w-lg space-y-6">
    <div>
        <x-breadcrumb :items="[
            ['label' => 'Admin', 'url' => route('admin.index')],
            ['label' => 'Terms', 'url' => route('admin.terms.index')],
            ['label' => 'Edit'],
        ]" />
        <h1 class="mt-2 text-2xl font-bold text-gray-900">Edit Term</h1>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form method="POST" action="{{ route('admin.terms.update', $term) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="academic_session_id" class="block text-sm font-medium text-gray-700 mb-1">
                    Academic Session <span class="text-red-500">*</span>
                </label>
                <select id="academic_session_id" name="academic_session_id"
                        class="w-full px-4 py-2 border @error('academic_session_id') border-red-400 @else border-gray-300 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach($sessions as $session)
                        <option value="{{ $session->id }}" {{ old('academic_session_id', $term->academic_session_id) == $session->id ? 'selected' : '' }}>
                            {{ $session->label }}
                        </option>
                    @endforeach
                </select>
                @error('academic_session_id')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                    Term Name <span class="text-red-500">*</span>
                </label>
                <select id="name" name="name"
                        class="w-full px-4 py-2 border @error('name') border-red-400 @else border-gray-300 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach($termNames as $termName)
                        <option value="{{ $termName->value }}" {{ old('name', $term->name->value) == $termName->value ? 'selected' : '' }}>
                            {{ $termName->value }}
                        </option>
                    @endforeach
                </select>
                @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="opening_date" class="block text-sm font-medium text-gray-700 mb-1">
                        Opening Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="opening_date" name="opening_date"
                           value="{{ old('opening_date', $term->opening_date->format('Y-m-d')) }}"
                           class="w-full px-4 py-2 border @error('opening_date') border-red-400 @else border-gray-300 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('opening_date')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="closing_date" class="block text-sm font-medium text-gray-700 mb-1">
                        Closing Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="closing_date" name="closing_date"
                           value="{{ old('closing_date', $term->closing_date->format('Y-m-d')) }}"
                           class="w-full px-4 py-2 border @error('closing_date') border-red-400 @else border-gray-300 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('closing_date')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-5 py-2 bg-blue-700 text-white text-sm font-medium rounded-lg hover:bg-blue-800 transition-colors">
                    Update Term
                </button>
                <a href="{{ route('admin.terms.index') }}"
                   class="px-5 py-2 text-sm font-medium text-gray-600 hover:text-gray-800 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
