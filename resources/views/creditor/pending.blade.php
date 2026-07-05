@extends('layouts.app')

@section('title', 'Pending Creditor Verifications')

@section('content')
<div class="space-y-6">
    <!-- Pending Creditors Section -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h1 class="text-2xl font-bold">Pending Creditor Verifications</h1>
            <p class="text-gray-600 mt-1">Review and verify new creditor registrations</p>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Registered</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($pendingCreditors as $creditor)
                    <tr>
                        <td class="px-6 py-4 font-medium">{{ $creditor->name }}</td>
                        <td class="px-6 py-4">{{ $creditor->email }}</td>
                        <td class="px-6 py-4">{{ $creditor->phone }}</td>
                        <td class="px-6 py-4">{{ $creditor->created_at->format('Y-m-d H:i') }}</td>
                        <td class="px-6 py-4 space-x-2">
                            <button onclick="openVerifyModal({{ $creditor->id }}, '{{ $creditor->name }}')" 
                                    class="bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600">
                                <i class="fas fa-check mr-1"></i>Verify
                            </button>
                            <button onclick="openRejectModal({{ $creditor->id }}, '{{ $creditor->name }}')" 
                                    class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">
                                <i class="fas fa-times mr-1"></i>Reject
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-check-circle text-4xl mb-2 block text-green-500"></i>
                            No pending creditor verifications
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Verified Creditors Section -->
    @if($verifiedCreditors->count() > 0)
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-xl font-bold">Verified Creditors</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Verified On</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($verifiedCreditors as $creditor)
                    <tr>
                        <td class="px-6 py-4 font-medium">{{ $creditor->name }}</td>
                        <td class="px-6 py-4">{{ $creditor->email }}</td>
                        <td class="px-6 py-4">{{ $creditor->verified_at ? $creditor->verified_at->format('Y-m-d H:i') : 'N/A' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">
                                <i class="fas fa-check-circle mr-1"></i>Verified
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>

<!-- Verify Modal -->
<div id="verifyModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold">Verify Creditor</h3>
            <button onclick="closeVerifyModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="verifyForm" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Verification Notes (Optional)</label>
                <textarea name="verification_notes" rows="3" 
                          class="w-full border rounded-lg px-3 py-2"
                          placeholder="Add any notes about this verification..."></textarea>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeVerifyModal()" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                    Verify Creditor
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold">Reject Creditor</h3>
            <button onclick="closeRejectModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="rejectForm" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Rejection Reason *</label>
                <textarea name="rejection_reason" rows="3" required
                          class="w-full border rounded-lg px-3 py-2"
                          placeholder="Please provide a reason for rejection..."></textarea>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeRejectModal()" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                    Reject Creditor
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openVerifyModal(creditorId, creditorName) {
        const modal = document.getElementById('verifyModal');
        const form = document.getElementById('verifyForm');
        form.action = '/admin/creditors/' + creditorId + '/verify';
        modal.classList.remove('hidden');
    }
    
    function closeVerifyModal() {
        document.getElementById('verifyModal').classList.add('hidden');
    }
    
    function openRejectModal(creditorId, creditorName) {
        const modal = document.getElementById('rejectModal');
        const form = document.getElementById('rejectForm');
        form.action = '/admin/creditors/' + creditorId + '/reject';
        modal.classList.remove('hidden');
    }
    
    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
    }
</script>
@endsection