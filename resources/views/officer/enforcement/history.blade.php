@extends('layouts.app')

@section('title', 'Enforcement History')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold">Enforcement History</h1>
                <p class="text-gray-600 mt-1">Loan #{{ $loan->id }} - {{ $loan->debtor->name }}</p>
            </div>
            <a href="{{ route('officer.enforcement.overdue') }}" class="text-blue-600 hover:text-blue-800">
                ← Back to Overdue Loans
            </a>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reminder Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Message</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Officer</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($logs as $log)
                <tr>
                    <td class="px-6 py-4">{{ $log->sent_at->format('Y-m-d H:i:s') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full 
                            @if($log->reminder_type == 'escalation') bg-purple-100 text-purple-800
                            @elseif($log->reminder_type == 'final') bg-red-100 text-red-800
                            @elseif($log->reminder_type == 'warning') bg-yellow-100 text-yellow-800
                            @else bg-blue-100 text-blue-800 @endif">
                            {{ ucfirst($log->reminder_type) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 max-w-md">{{ Str::limit($log->message_content, 100) }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full {{ $log->status == 'sent' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst($log->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">{{ $log->officer->name }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        No enforcement history found for this loan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection