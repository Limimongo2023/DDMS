@extends('layouts.app')

@section('title', 'Enforcement Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <div>
                <h1 class="text-2xl font-bold">Enforcement Dashboard</h1>
                <p class="text-gray-600 mt-1">Manage overdue loans and send SMS reminders</p>
            </div>
            
         
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-lg shadow p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm">Total Overdue</p>
                    <p class="text-3xl font-bold" id="totalOverdue">--</p>
                </div>
                <i class="fas fa-clock text-4xl text-red-200"></i>
            </div>
        </div>
        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-lg shadow p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm">Outstanding Amount</p>
                    <p class="text-2xl font-bold" id="totalOutstanding">--</p>
                </div>
                <i class="fas fa-money-bill-wave text-4xl text-yellow-200"></i>
            </div>
        </div>
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg shadow p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm">Reminders Sent</p>
                    <p class="text-3xl font-bold" id="totalReminders">--</p>
                </div>
                <i class="fas fa-envelope text-4xl text-purple-200"></i>
            </div>
        </div>
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm">Success Rate</p>
                    <p class="text-3xl font-bold" id="successRate">--%</p>
                </div>
                <i class="fas fa-check-circle text-4xl text-green-200"></i>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-bullhorn text-2xl text-blue-600"></i>
                </div>
                <h3 class="text-lg font-bold mb-2">Send Bulk Reminders</h3>
                <p class="text-gray-500 text-sm mb-4">Send SMS reminders to all overdue debtors at once</p>
                <button onclick="openBulkModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 w-full">
                    Send Bulk SMS
                </button>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <div class="text-center">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-chart-bar text-2xl text-yellow-600"></i>
                </div>
                <h3 class="text-lg font-bold mb-2">Overdue Analysis</h3>
                <p class="text-gray-500 text-sm mb-4">View detailed overdue statistics and trends</p>
                <a href="{{ route('officer.enforcement.overdue') }}" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 inline-block w-full text-center">
                    View Analysis
                </a>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <div class="text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-file-alt text-2xl text-green-600"></i>
                </div>
                <h3 class="text-lg font-bold mb-2">Enforcement Report</h3>
                <p class="text-gray-500 text-sm mb-4">Generate comprehensive enforcement reports</p>
                <a href="{{ route('officer.enforcement.report') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 inline-block w-full text-center">
                    View Report
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Overdue Loans -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b flex justify-between items-center">
            <h2 class="text-xl font-bold">Recent Overdue Loans</h2>
            <a href="{{ route('officer.enforcement.overdue') }}" class="text-blue-600 hover:text-blue-800">View All →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full" id="recentTable">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Debtor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Outstanding</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Days Overdue</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200" id="recentTableBody">
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-spinner fa-spin text-2xl"></i> Loading...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bulk SMS Modal -->
<div id="bulkModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold">Send Bulk SMS Reminders</h3>
            <button onclick="closeBulkModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="bulkForm" method="POST" action="{{ route('officer.enforcement.send.bulk') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Select Overdue Range</label>
                <select name="type" id="reminderType" class="w-full border rounded-lg px-3 py-2">
                    <option value="all">All Overdue Loans</option>
                    <option value="warning">Warning (14-29 days)</option>
                    <option value="critical">Critical (30-59 days)</option>
                    <option value="escalated">Escalated (60+ days)</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Message Preview</label>
                <div id="messagePreview" class="bg-gray-100 p-3 rounded-lg text-sm text-gray-600">
                    Select an option to preview message
                </div>
            </div>
            <div class="flex justify-end space-x-2 mt-6">
                <button type="button" onclick="closeBulkModal()" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-paper-plane mr-2"></i>Send Reminders
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Load dashboard data
    async function loadDashboardData() {
        try {
            const response = await fetch('{{ route("officer.enforcement.stats") }}');
            const data = await response.json();
            
            document.getElementById('totalOverdue').textContent = data.total_overdue || 0;
            document.getElementById('totalOutstanding').textContent = 'TZS ' + (data.total_outstanding || 0).toLocaleString();
            document.getElementById('totalReminders').textContent = data.total_reminders || 0;
            document.getElementById('successRate').textContent = (data.success_rate || 0) + '%';
            
            // Load recent loans
            const loansResponse = await fetch('{{ route("officer.enforcement.recent") }}');
            const loans = await loansResponse.json();
            
            const tbody = document.getElementById('recentTableBody');
            if (loans.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-12 text-center text-gray-500">No overdue loans found</td></tr>';
                return;
            }
            
            tbody.innerHTML = loans.map(loan => `
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="font-medium">${loan.debtor_name}</div>
                        <div class="text-xs text-gray-500">${loan.debtor_email}</div>
                    </td>
                    <td class="px-6 py-4">${loan.debtor_phone}</td>
                    <td class="px-6 py-4 text-red-600 font-bold">TZS ${Number(loan.outstanding).toLocaleString()}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full ${getDaysClass(loan.days_overdue)}">
                            ${loan.days_overdue} days
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full ${getStatusClass(loan.enforcement_status)}">
                            ${loan.enforcement_status}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <button onclick="sendReminder(${loan.id})" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-envelope mr-1"></i>SMS
                        </button>
                    </td>
                </tr>
            `).join('');
        } catch (error) {
            console.error('Error loading data:', error);
        }
    }
    
    function getDaysClass(days) {
        if (days >= 60) return 'bg-purple-100 text-purple-800';
        if (days >= 30) return 'bg-red-100 text-red-800';
        if (days >= 14) return 'bg-yellow-100 text-yellow-800';
        return 'bg-orange-100 text-orange-800';
    }
    
    function getStatusClass(status) {
        const classes = {
            'escalated': 'bg-purple-100 text-purple-800',
            'critical': 'bg-red-100 text-red-800',
            'warning': 'bg-yellow-100 text-yellow-800',
            'normal': 'bg-green-100 text-green-800'
        };
        return classes[status] || 'bg-gray-100 text-gray-800';
    }
    
    function sendReminder(loanId) {
        if (confirm('Send SMS reminder to this debtor?')) {
            window.location.href = '/officer/enforcement/send-reminder/' + loanId;
        }
    }
    
    function openBulkModal() {
        document.getElementById('bulkModal').classList.remove('hidden');
    }
    
    function closeBulkModal() {
        document.getElementById('bulkModal').classClassList.add('hidden');
    }
    
    // Message preview
    document.getElementById('reminderType').addEventListener('change', async function() {
        const type = this.value;
        const response = await fetch(`/officer/enforcement/preview-message?type=${type}`);
        const data = await response.json();
        document.getElementById('messagePreview').textContent = data.message;
    });
    
    // Load data on page load
    document.addEventListener('DOMContentLoaded', loadDashboardData);
</script>
@endsection