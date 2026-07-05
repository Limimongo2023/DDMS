@extends('layouts.app')

@section('title', 'Debtor Dashboard')

@section('content')
<div class="space-y-6">
    <h1 class="text-3xl font-bold text-gray-800">Debtor Dashboard</h1>
    <p class="text-gray-600">Welcome back, {{ Auth::user()->name }}!</p>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Applications</p>
                    <p class="text-2xl font-bold">{{ $stats['total_applications'] ?? 0 }}</p>
                </div>
                <i class="fas fa-file-alt text-3xl text-blue-500"></i>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Active Loans</p>
                    <p class="text-2xl font-bold">{{ $stats['active_loans'] ?? 0 }}</p>
                </div>
                <i class="fas fa-check-circle text-3xl text-green-500"></i>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Borrowed</p>
                    <p class="text-xl font-bold">TZS {{ number_format($stats['total_borrowed'] ?? 0, 0) }}</p>
                </div>
                <i class="fas fa-money-bill-wave text-3xl text-purple-500"></i>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Outstanding Balance</p>
                    <p class="text-xl font-bold text-red-600">TZS {{ number_format($stats['outstanding_balance'] ?? 0, 0) }}</p>
                </div>
                <i class="fas fa-exclamation-triangle text-3xl text-red-500"></i>
            </div>
        </div>
    </div>

    <!-- Active Loans Section -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-xl font-bold">My Active Loans</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Creditor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Loan Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Principal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Interest</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Due</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Repaid</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Remaining</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($activeLoans ?? [] as $loan)
                    <tr>
                        <td class="px-6 py-4">{{ $loan->loan->creditor->name }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full {{ $loan->loan->loan_type == 'money' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                {{ ucfirst($loan->loan->loan_type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">TZS {{ number_format($loan->requested_amount, 2) }}</td>
                        <td class="px-6 py-4 text-orange-600">
                            TZS {{ number_format($loan->interest_amount ?? 0, 2) }}
                        </td>
                        <td class="px-6 py-4 font-bold">
                            TZS {{ number_format($loan->total_due ?? 0, 2) }}
                        </td>
                        <td class="px-6 py-4 text-green-600">
                            TZS {{ number_format($loan->total_paid ?? 0, 2) }}
                        </td>
                        <td class="px-6 py-4 text-red-600 font-bold">
                            TZS {{ number_format($loan->remaining ?? 0, 2) }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full {{ $loan->due_date && $loan->due_date < now() ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $loan->due_date ? $loan->due_date->format('Y-m-d') : 'N/A' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-2 block"></i>
                                No active loans found
                                <div class="mt-2">
                                    <a href="{{ route('debtor.loans.browse') }}" class="text-blue-600 hover:text-blue-800">
                                        Browse available loans →
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <a href="{{ route('debtor.loans.browse') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow p-6 text-white hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <i class="fas fa-search text-3xl mb-2"></i>
                    <h3 class="text-lg font-bold">Browse Loans</h3>
                    <p class="text-sm opacity-90">Find the best loan offers</p>
                </div>
                <i class="fas fa-arrow-right text-2xl"></i>
            </div>
        </a>
        <a href="{{ route('debtor.applications') }}" class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg shadow p-6 text-white hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <i class="fas fa-file-alt text-3xl mb-2"></i>
                    <h3 class="text-lg font-bold">My Applications</h3>
                    <p class="text-sm opacity-90">Track your loan applications</p>
                </div>
                <i class="fas fa-arrow-right text-2xl"></i>
            </div>
        </a>
    </div>
</div>
@endsection