@extends('layouts.app')

@section('title', 'Enforcement Report')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold">Enforcement Report</h1>
        <p class="text-gray-600 mt-1">SMS reminder statistics and performance</p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-blue-50 rounded-lg shadow p-6 text-center">
            <p class="text-blue-600 text-sm">Total Overdue</p>
            <p class="text-3xl font-bold text-blue-700">{{ $stats['total_overdue'] }}</p>
        </div>
        <div class="bg-green-50 rounded-lg shadow p-6 text-center">
            <p class="text-green-600 text-sm">Total Reminders Sent</p>
            <p class="text-3xl font-bold text-green-700">{{ $stats['total_reminders_sent'] }}</p>
        </div>
        <div class="bg-purple-50 rounded-lg shadow p-6 text-center">
            <p class="text-purple-600 text-sm">Avg Reminders/Loan</p>
            <p class="text-3xl font-bold text-purple-700">{{ $stats['avg_reminders_per_loan'] }}</p>
        </div>
        <div class="bg-yellow-50 rounded-lg shadow p-6 text-center">
            <p class="text-yellow-600 text-sm">Success Rate</p>
            <p class="text-3xl font-bold text-yellow-700">{{ $stats['success_rate'] }}%</p>
        </div>
    </div>
    
    <!-- Overdue Distribution -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-bold mb-4">Overdue Distribution</h2>
        <div class="grid grid-cols-4 gap-4">
            <div>
                <div class="bg-green-100 rounded-lg p-3 text-center">
                    <p class="text-sm text-green-600">0-14 days</p>
                    <p class="text-2xl font-bold text-green-700">{{ $overdueStats['0_14_days'] }}</p>
                </div>
            </div>
            <div>
                <div class="bg-yellow-100 rounded-lg p-3 text-center">
                    <p class="text-sm text-yellow-600">15-29 days</p>
                    <p class="text-2xl font-bold text-yellow-700">{{ $overdueStats['15_29_days'] }}</p>
                </div>
            </div>
            <div>
                <div class="bg-red-100 rounded-lg p-3 text-center">
                    <p class="text-sm text-red-600">30-59 days</p>
                    <p class="text-2xl font-bold text-red-700">{{ $overdueStats['30_59_days'] }}</p>
                </div>
            </div>
            <div>
                <div class="bg-purple-100 rounded-lg p-3 text-center">
                    <p class="text-sm text-purple-600">60+ days</p>
                    <p class="text-2xl font-bold text-purple-700">{{ $overdueStats['60_plus_days'] }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Reminders -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-lg font-bold">Recent Reminders</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Debtor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Officer</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($recentReminders as $reminder)
                    <tr>
                        <td class="px-6 py-4">{{ $reminder->sent_at->format('Y-m-d H:i') }}</td>
                        <td class="px-6 py-4">{{ $reminder->loanApplication->debtor->name }}</td>
                        <td class="px-6 py-4">{{ ucfirst($reminder->reminder_type) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full {{ $reminder->status == 'sent' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($reminder->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">{{ $reminder->officer->name }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection