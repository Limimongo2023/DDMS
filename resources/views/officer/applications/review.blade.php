@extends('layouts.app')

@section('title', 'Review Application')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h1 class="text-2xl font-bold">Review Loan Application</h1>
            <p class="text-gray-600 mt-1">Application #{{ $application->id }}</p>
        </div>
        
        <div class="p-6">
            <!-- Application Details -->
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h3 class="text-lg font-semibold mb-3">Debtor Information</h3>
                    <div class="space-y-2">
                        <p><strong>Name:</strong> {{ $application->debtor->name }}</p>
                        <p><strong>Email:</strong> {{ $application->debtor->email }}</p>
                        <p><strong>Phone:</strong> {{ $application->debtor->phone }}</p>
                        <p><strong>Address:</strong> {{ $application->debtor->address ?? 'N/A' }}</p>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-3">Loan Information</h3>
                    <div class="space-y-2">
                        <p><strong>Creditor:</strong> {{ $application->loan->creditor->name }}</p>
                        <p><strong>Loan Type:</strong> {{ ucfirst($application->loan->loan_type) }}</p>
                        <p><strong>Requested Amount:</strong> TZS {{ number_format($application->requested_amount, 2) }}</p>
                        <p><strong>Interest Rate:</strong> {{ $application->loan->interest_rate }}%</p>
                        <p><strong>Repayment Period:</strong> {{ $application->loan->repayment_period_days }} days</p>
                        @if($application->purpose)
                        <p><strong>Purpose:</strong> {{ $application->purpose }}</p>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="border-t pt-6">
                <h3 class="text-lg font-semibold mb-3">Review Decision</h3>
                <form method="POST" action="{{ route('officer.applications.status', $application->id) }}" id="reviewForm">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Status</label>
                            <select name="status" id="statusSelect" class="w-full md:w-64 border rounded-lg px-3 py-2" required>
                                <option value="">Select Status...</option>
                                <option value="approved">Approve Application</option>
                                <option value="rejected">Reject Application</option>
                            </select>
                        </div>
                        
                        <div id="rejectionReasonDiv" style="display: none;">
                            <label class="block text-gray-700 font-bold mb-2">Rejection Reason</label>
                            <textarea name="rejection_reason" rows="3" class="w-full border rounded-lg px-3 py-2" placeholder="Please provide a reason for rejection..."></textarea>
                        </div>
                        
                        <div class="flex space-x-3">
                            <button type="submit" class="gradient-bg text-white px-6 py-2 rounded-lg hover:opacity-90">
                                Submit Decision
                            </button>
                            <a href="{{ route('officer.dashboard') }}" class="px-6 py-2 border rounded-lg hover:bg-gray-50">
                                Cancel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('statusSelect').addEventListener('change', function() {
        const rejectionDiv = document.getElementById('rejectionReasonDiv');
        if (this.value === 'rejected') {
            rejectionDiv.style.display = 'block';
        } else {
            rejectionDiv.style.display = 'none';
        }
    });
</script>
@endsection