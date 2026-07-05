@extends('layouts.app')

@section('title', 'Track Debtors')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <h1 class="text-2xl font-bold">Track My Debtors</h1>
        @if($assignedOfficerId)
            <p class="text-sm text-gray-600 mt-1">
                <i class="fas fa-user-shield mr-1"></i> Your assigned officer ID: {{ $assignedOfficerId }}
            </p>
        @endif
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Debtor Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Borrowed</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Repaid</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Outstanding</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($debtors as $debtor)
                <tr>
                    <td class="px-6 py-4 font-medium">{{ $debtor->name }}</td>
                    <td class="px-6 py-4">{{ $debtor->email }}</td>
                    <td class="px-6 py-4">{{ $debtor->phone }}</td>
                    <td class="px-6 py-4">
                        TZS {{ number_format($debtor->loanApplications->sum('requested_amount'), 2) }}
                    </td>
                    <td class="px-6 py-4 text-green-600">
                        TZS {{ number_format($debtor->loanApplications->sum(function($app) {
                            return $app->repayments->sum('amount_paid');
                        }), 2) }}
                    </td>
                    <td class="px-6 py-4 text-red-600">
                        TZS {{ number_format($debtor->loanApplications->sum('requested_amount') - 
                            $debtor->loanApplications->sum(function($app) {
                                return $app->repayments->sum('amount_paid');
                            }), 2) }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">No debtors found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection