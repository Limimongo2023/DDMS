@extends('layouts.app')

@section('title', 'Track Debtors')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <h1 class="text-2xl font-bold">Track Assigned Debtors</h1>
        <p class="text-gray-600 mt-1">Monitor debtors assigned to your creditors</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Debtor Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Creditor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Loan Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Repaid</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Outstanding</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($debtors ?? [] as $debtor)
                    @foreach($debtor->loanApplications as $app)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $debtor->name }}</div>
                            <div class="text-xs text-gray-500">ID: {{ $debtor->id }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div>{{ $debtor->email }}</div>
                            <div class="text-xs text-gray-500">{{ $debtor->phone }}</div>
                        </td>
                        <td class="px-6 py-4">{{ $app->loan->creditor->name }}</td>
                        <td class="px-6 py-4">TZS {{ number_format($app->requested_amount, 2) }}</td>
                        <td class="px-6 py-4 text-green-600">
                            TZS {{ number_format($app->repayments->sum('amount_paid'), 2) }}
                            <br>
                            <span class="text-xs">{{ $app->repayments->count() }} payments</span>
                        </td>
                        <td class="px-6 py-4 text-red-600 font-bold">
                            TZS {{ number_format($app->requested_amount - $app->repayments->sum('amount_paid'), 2) }}
                        </td>
                        <td class="px-6 py-4">
                            @if($app->due_date)
                                <span class="px-2 py-1 text-xs rounded-full {{ $app->due_date < now() ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                    {{ $app->due_date->format('Y-m-d') }}
                                </span>
                                @if($app->due_date < now())
                                    <div class="text-xs text-red-600 mt-1 font-bold">
                                        {{ abs($app->due_date->diffInDays(now())) }} days overdue
                                    </div>
                                @endif
                            @else
                                <span class="text-gray-400">Not set</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('officer.reports.debtor', $debtor->id) }}" 
                               class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-chart-line mr-1"></i> View Report
                            </a>
                        </td>
                    </tr>
                    @endforeach
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-users text-4xl mb-2 block"></i>
                            No debtors assigned to track
                            <div class="text-sm mt-2">When creditors are assigned to you, their debtors will appear here.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection