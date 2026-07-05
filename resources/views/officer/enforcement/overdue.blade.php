@extends('layouts.app')

@section('title', 'Overdue Loans')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <div>
                <h1 class="text-2xl font-bold">Overdue Loans</h1>
                <p class="text-gray-600 mt-1">Manage and send reminders to overdue debtors</p>
            </div>
            <div class="flex space-x-3">
                <button onclick="sendBulkReminders()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    <i class="fas fa-bullhorn mr-2"></i>Bulk Reminders
                </button>
                <a href="{{ route('officer.enforcement.index') }}" class="border px-4 py-2 rounded-lg hover:bg-gray-50">
                    <i class="fas fa-arrow-left mr-2"></i>Back
                </a>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex flex-wrap gap-4">
            <select id="statusFilter" class="border rounded-lg px-3 py-2">
                <option value="all">All Status</option>
                <option value="normal">Normal (0-13 days)</option>
                <option value="warning">Warning (14-29 days)</option>
                <option value="critical">Critical (30-59 days)</option>
                <option value="escalated">Escalated (60+ days)</option>
            </select>
            <input type="text" id="searchInput" placeholder="Search debtor..." class="border rounded-lg px-3 py-2 w-64">
            <button onclick="filterTable()" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">Filter</button>
        </div>
    </div>

    <!-- Overdue Loans Table -->
    <div class="bg-white rounded-lg shadow">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Debtor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Loan Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Outstanding</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Days Overdue</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reminders</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200" id="overdueTableBody">
                    @forelse($overdueLoans as $loan)
                    <tr class="hover:bg-gray-50" data-status="{{ $loan->enforcement_status }}" data-name="{{ strtolower($loan->debtor->name) }}">
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $loan->debtor->name }}</div>
                            <div class="text-xs text-gray-500">{{ $loan->debtor->email }}</div>
                        </td>
                        <td class="px-6 py-4">{{ $loan->debtor->phone }}</td>
                        <td class="px-6 py-4">TZS {{ number_format($loan->requested_amount, 0) }}</td>
                        <td class="px-6 py-4 text-red-600 font-bold">TZS {{ number_format($loan->outstanding, 0) }}</td>
                        <td class="px-6 py-4">{{ $loan->due_date->format('Y-m-d') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full 
                                @if($loan->days_overdue >= 60) bg-purple-100 text-purple-800
                                @elseif($loan->days_overdue >= 30) bg-red-100 text-red-800
                                @elseif($loan->days_overdue >= 14) bg-yellow-100 text-yellow-800
                                @else bg-orange-100 text-orange-800 @endif">
                                {{ $loan->days_overdue }} days
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full 
                                @if($loan->enforcement_status == 'escalated') bg-purple-100 text-purple-800
                                @elseif($loan->enforcement_status == 'critical') bg-red-100 text-red-800
                                @elseif($loan->enforcement_status == 'warning') bg-yellow-100 text-yellow-800
                                @else bg-green-100 text-green-800 @endif">
                                {{ ucfirst($loan->enforcement_status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-bold">{{ $loan->reminder_count }}</span>
                        </td>
                        <td class="px-6 py-4 space-x-2">
                            <button onclick="sendReminder({{ $loan->id }})" class="text-blue-600 hover:text-blue-800" title="Send SMS">
                                <i class="fas fa-envelope mr-1"></i>SMS
                            </button>
                            <button onclick="viewHistory({{ $loan->id }})" class="text-gray-600 hover:text-gray-800" title="History">
                                <i class="fas fa-history"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-check-circle text-4xl mb-2 block text-green-500"></i>
                            No overdue loans! Great job!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function sendReminder(loanId) {
        if (confirm('Send SMS reminder to this debtor?')) {
            fetch(`/officer/enforcement/send-reminder/${loanId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            }).then(response => response.json())
              .then(data => {
                  alert(data.message);
                  location.reload();
              });
        }
    }
    
    function sendBulkReminders() {
        if (confirm('Send bulk reminders to all overdue debtors?')) {
            fetch('{{ route("officer.enforcement.send.bulk") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ type: 'all' })
            }).then(response => response.json())
              .then(data => {
                  alert(data.message);
                  location.reload();
              });
        }
    }
    
    function viewHistory(loanId) {
        window.location.href = `/officer/enforcement/history/${loanId}`;
    }
    
    function filterTable() {
        const status = document.getElementById('statusFilter').value;
        const search = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#overdueTableBody tr');
        
        rows.forEach(row => {
            if (row.cells && row.cells.length > 0) {
                const rowStatus = row.getAttribute('data-status');
                const rowName = row.getAttribute('data-name');
                
                let show = true;
                if (status !== 'all' && rowStatus !== status) show = false;
                if (search && !rowName.includes(search)) show = false;
                
                row.style.display = show ? '' : 'none';
            }
        });
    }
</script>
@endsection