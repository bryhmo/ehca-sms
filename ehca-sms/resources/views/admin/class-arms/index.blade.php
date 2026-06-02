@extends('layouts.app')

@section('title', 'Class Arms')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <x-breadcrumb :items="[
                ['label' => 'Admin', 'url' => route('admin.index')],
                ['label' => 'Classes', 'url' => route('admin.classes.index')],
                ['label' => 'Class Arms'],
            ]" />
            <h1 class="mt-2 text-2xl font-bold text-gray-900">Class Arms</h1>
        </div>
    </div>

    {{-- Create Class Arm --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4">Add Class Arm</h2>
        <form method="POST" action="{{ route('admin.class-arms.store') }}" class="flex flex-wrap gap-4 items-end">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Class</label>
                <select name="school_class_id"
                        class="px-4 py-2 border @error('school_class_id') border-red-400 @else border-gray-300 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Select class...</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ old('school_class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->name->value }}
                        </option>
                    @endforeach
                </select>
                @error('school_class_id')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Arm</label>
                <select name="arm_id"
                        class="px-4 py-2 border @error('arm_id') border-red-400 @else border-gray-300 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Select arm...</option>
                    @foreach($arms as $arm)
                        <option value="{{ $arm->id }}" {{ old('arm_id') == $arm->id ? 'selected' : '' }}>
                            {{ $arm->name->value }}
                        </option>
                    @endforeach
                </select>
                @error('arm_id')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit"
                    class="px-5 py-2 bg-blue-700 text-white text-sm font-medium rounded-lg hover:bg-blue-800 transition-colors">
                Add
            </button>
        </form>
    </div>

    {{-- Class Arms Table --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left font-semibold text-gray-600">Class Arm</th>
                    <th class="px-6 py-3 text-left font-semibold text-gray-600">Class Teacher</th>
                    <th class="px-6 py-3 text-right font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($classArms as $classArm)
                    <tr class="hover:bg-gray-50 transition-colors" x-data="{ showAssign: false }">
                        <td class="px-6 py-4 font-medium text-gray-900">
                            {{ $classArm->schoolClass->name->value }}{{ $classArm->arm->name->value }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            @php
                                $teacher = $classArm->classArmTeachers->sortByDesc('created_at')->first()?->teacher;
                            @endphp
                            {{ $teacher?->name ?? '—' }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <button @click="showAssign = !showAssign"
                                        class="px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors">
                                    Assign Teacher
                                </button>
                                <form method="POST" action="{{ route('admin.class-arms.destroy', $classArm) }}"
                                      onsubmit="return confirm('Delete this class arm?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition-colors">
                                        Delete
                                    </button>
                                </form>
                            </div>
                            {{-- Inline assign teacher form --}}
                            <div x-show="showAssign" x-cloak class="mt-3 p-4 bg-gray-50 rounded-lg border border-gray-200">
                                <form method="POST" action="{{ route('admin.class-arms.assign-teacher', $classArm) }}"
                                      class="flex flex-wrap gap-3 items-end">
                                    @csrf
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">Teacher</label>
                                        <select name="teacher_user_id"
                                                class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            <option value="">Select teacher...</option>
                                            @foreach($teachers as $teacher)
                                                <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">Session</label>
                                        <select name="academic_session_id"
                                                class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            <option value="">Select session...</option>
                                            @foreach($sessions as $session)
                                                <option value="{{ $session->id }}">{{ $session->label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">Term</label>
                                        <select name="term_id"
                                                class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            <option value="">Select term...</option>
                                            @foreach($terms as $term)
                                                <option value="{{ $term->id }}">{{ $term->academicSession->label }} — {{ $term->name->value }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="submit"
                                            class="px-4 py-1.5 bg-blue-700 text-white text-xs font-medium rounded-lg hover:bg-blue-800 transition-colors">
                                        Assign
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-12 text-center text-gray-400">No class arms found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($classArms->hasPages())
        <div>{{ $classArms->links() }}</div>
    @endif
</div>
@endsection
