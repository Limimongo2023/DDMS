@extends('layouts.app')

@section('title', 'Loan Applications - Admin')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <h1 class="text-2xl font-bold">All Loan Applications</h1>
        <p class="text-gray-600 mt-1">Manage and review all loan applications</p>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Debtor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Creditor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Loan Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($applications as $app)
                <tr>
                    <td class="px-6 py-4 text-sm">{{ $app->id }}</td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $app->debtor->name }}</div>
                        <div class="text-xs text-gray-500">{{ $app->debtor->email }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900">{{ $app->loan->creditor->name }}</div>
                        <div class="text-xs text-gray-500">{{ $app->loan->creditor->email }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full 
                            @if($app->loan->loan_type == 'money') bg-blue-100 text-blue-800
                            @else bg-green-100 text-green-800 @endif">
                            {{ ucfirst($app->loan->loan_type) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">TZS {{ number_format($app->requested_amount, 2) }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full 
                            @if($app->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($app->status == 'approved') bg-blue-100 text-blue-800
                            @elseif($app->status == 'disbursed') bg-green-100 text-green-800
                            @elseif($app->status == 'completed') bg-purple-100 text-purple-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($app->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">{{ $app->created_at->format('Y-m-d H:i') }}</td>
                    <td class="px-6 py-4">
                        <button onclick="showStatusModal({{ $app->id }}, '{{ $app->status }}')" 
                                class="text-blue-600 hover:text-blue-800 text-sm">
                            <i class="fas fa-edit mr-1"></i> Update Status
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-2 block"></i>
                        No applications found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="p-6 border-t">
        {{ $applications->links() }}
    </div>
</div>

<!-- Status Update Modal -->
<div id="statusModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold">Update Application Status</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="statusForm" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">New Status</label>
                <select name="status" id="statusSelect" class="w-full border rounded-lg px-3 py-2">
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                    <option value="disbursed">Disbursed</option>
                    <option value="completed">Completed</option>
                </select>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
                <button type="submit" class="px-4 py-2 gradient-bg text-white rounded hover:opacity-90">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
    function showStatusModal(id, currentStatus) {
        const modal = document.getElementById('statusModal');
        const form = document.getElementById('statusForm');
        const select = document.getElementById('statusSelect');
        
        form.action = '/admin/applications/' + id + '/status';
        select.value = currentStatus;
        modal.classList.remove('hidden');
    }
    
    function closeModal() {
        document.getElementById('statusModal').classList.add('hidden');
    }
    
    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('statusModal');
        if (event.target == modal) {
            modal.classList.add('hidden');
        }
    }
</script>
@endsection