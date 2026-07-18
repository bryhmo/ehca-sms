<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Staff Status History') }} - {{ $staffProfile->full_name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Staff Profile Summary -->
                    <div class="mb-6 pb-6 border-b">
                        <h3 class="text-lg font-semibold mb-2">Staff Information</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">Staff ID:</p>
                                <p class="font-medium">{{ $staffProfile->staff_id }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Current Status:</p>
                                <p class="font-medium">
                                    <span class="px-2 py-1 rounded text-sm
                                        @if($staffProfile->employment_status->value === 'Active') bg-green-100 text-green-800
                                        @elseif($staffProfile->employment_status->value === 'On Leave') bg-yellow-100 text-yellow-800
                                        @elseif($staffProfile->employment_status->value === 'Suspended') bg-red-100 text-red-800
                                        @elseif($staffProfile->employment_status->value === 'Retired') bg-gray-100 text-gray-800
                                        @elseif($staffProfile->employment_status->value === 'Resigned') bg-gray-100 text-gray-800
                                        @endif">
                                        {{ $staffProfile->employment_status->value }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Status History -->
                    <h3 class="text-lg font-semibold mb-4">Status History</h3>
                    
                    @if($history->isEmpty())
                        <p class="text-gray-500 text-center py-8">No status history available.</p>
                    @else
                        <div class="space-y-4">
                            @foreach($history as $record)
                                <div class="border rounded-lg p-4 hover:bg-gray-50">
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-2 mb-2">
                                                <span class="px-2 py-1 rounded text-sm bg-gray-100 text-gray-800">
                                                    {{ $record->old_status->value }}
                                                </span>
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                                </svg>
                                                <span class="px-2 py-1 rounded text-sm
                                                    @if($record->new_status->value === 'Active') bg-green-100 text-green-800
                                                    @elseif($record->new_status->value === 'On Leave') bg-yellow-100 text-yellow-800
                                                    @elseif($record->new_status->value === 'Suspended') bg-red-100 text-red-800
                                                    @elseif($record->new_status->value === 'Retired') bg-gray-100 text-gray-800
                                                    @elseif($record->new_status->value === 'Resigned') bg-gray-100 text-gray-800
                                                    @endif">
                                                    {{ $record->new_status->value }}
                                                </span>
                                            </div>
                                            
                                            @if($record->reason)
                                                <p class="text-sm text-gray-600 mb-2">
                                                    <span class="font-medium">Reason:</span> {{ $record->reason }}
                                                </p>
                                            @endif
                                            
                                            <div class="text-xs text-gray-500 space-y-1">
                                                <p>
                                                    <span class="font-medium">Effective Date:</span>
                                                    {{ $record->effective_date->format('F d, Y') }}
                                                </p>
                                                <p>
                                                    <span class="font-medium">Changed By:</span>
                                                    {{ $record->changedBy->name ?? 'System' }}
                                                </p>
                                                <p>
                                                    <span class="font-medium">Recorded:</span>
                                                    {{ $record->created_at->format('F d, Y \a\t h:i A') }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Back Button -->
                    <div class="mt-6">
                        <a href="{{ route('admin.staff-profiles.show', $staffProfile) }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Back to Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
