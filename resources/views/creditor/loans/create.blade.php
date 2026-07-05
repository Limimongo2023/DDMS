@extends('layouts.app')

@section('title', 'Create Loan')

@section('content')
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold mb-6">Create New Loan</h1>

        <form method="POST" action="{{ route('creditor.loans.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Loan Type</label>
                <select name="loan_type" id="loan_type" class="w-full border rounded-lg px-3 py-2" required>
                    <option value="money">Money Loan</option>
                    <option value="goods">Goods Loan</option>
                </select>
            </div>

            <div id="money_fields">
                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Minimum Amount (TZS)</label>
                        <input type="number" name="min_amount" step="0.01" class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Maximum Amount (TZS)</label>
                        <input type="number" name="max_amount" step="0.01" class="w-full border rounded-lg px-3 py-2">
                    </div>
                </div>
            </div>

            <div id="goods_fields" style="display: none;">
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Goods Name</label>
                    <input type="text" name="goods_name" class="w-full border rounded-lg px-3 py-2">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Goods Description</label>
                    <textarea name="goods_description" rows="3" class="w-full border rounded-lg px-3 py-2"></textarea>
                </div>
                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Goods Price (TZS)</label>
                        <input type="number" name="goods_price" step="0.01" class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Goods Image</label>
                        <input type="file" name="goods_image" accept="image/*" class="w-full border rounded-lg px-3 py-2">
                    </div>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Interest Rate (%)</label>
                    <input type="number" name="interest_rate" step="0.01" class="w-full border rounded-lg px-3 py-2"
                        required>
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Repayment Period (Days)</label>
                    <input type="number" name="repayment_period_days" class="w-full border rounded-lg px-3 py-2" required>
                </div>
            </div>
            <!-- LOCATION FIELD (NEW) -->
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Location</label>
                <input type="text" name="location" class="w-full border rounded-lg px-3 py-2"
                    placeholder="e.g. Kariakoo, Dar es Salaam">
            </div>
            <div class="flex justify-end">
                <button type="submit" class="gradient-bg text-white px-6 py-2 rounded-lg hover:opacity-90">
                    Create Loan
                </button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('loan_type').addEventListener('change', function () {
            const moneyFields = document.getElementById('money_fields');
            const goodsFields = document.getElementById('goods_fields');

            if (this.value === 'money') {
                moneyFields.style.display = 'block';
                goodsFields.style.display = 'none';
            } else {
                moneyFields.style.display = 'none';
                goodsFields.style.display = 'block';
            }
        });
    </script>
@endsection