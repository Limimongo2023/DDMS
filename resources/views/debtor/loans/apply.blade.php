@extends('layouts.app')

@section('title', 'Apply for Loan')

@section('content')
    <div class="max-w-2xl mx-auto">

        <div class="bg-white rounded-lg shadow">

            <div class="p-6 border-b">
                <h1 class="text-2xl font-bold">Apply for Loan</h1>
                <p class="text-gray-600 mt-1">Complete KYC + loan application form</p>
            </div>

            <div class="p-6">

                @if($loan)

                                <!-- LOAN SUMMARY -->
                                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                                    <h3 class="font-bold mb-3">Loan Details</h3>

                                    <div class="grid grid-cols-2 gap-2 text-sm">
                                        <p><strong>Creditor:</strong> {{ $loan->creditor->name ?? 'N/A' }}</p>
                                        <p><strong>Loan Type:</strong> {{ ucfirst($loan->loan_type ?? 'N/A') }}</p>

                                        @if($loan->loan_type === 'money')
                                            <p><strong>Range:</strong>
                                                TZS {{ number_format($loan->min_amount ?? 0) }} -
                                                {{ number_format($loan->max_amount ?? 0) }}
                                            </p>
                                            <p><strong>Interest:</strong> {{ $loan->interest_rate ?? 0 }}%</p>
                                        @else
                                            <p><strong>Item:</strong> {{ $loan->goods_name ?? 'N/A' }}</p>
                                            <p><strong>Price:</strong> TZS {{ number_format($loan->goods_price ?? 0) }}</p>
                                        @endif

                                        <p><strong>Repayment:</strong> {{ $loan->repayment_period_days ?? 'N/A' }} days</p>
                                    </div>
                                </div>

                                <!-- FORM -->
                                <form method="POST" action="{{ route('debtor.loans.apply', $loan->id) }}" enctype="multipart/form-data">

                                    @csrf

                                    <!-- AMOUNT -->
                                    @if($loan->loan_type === 'money')
                                        <div class="mb-4">
                                            <label class="block font-bold mb-2">Amount (TZS) *</label>
                                            <input type="number" name="requested_amount" required min="{{ $loan->min_amount ?? 0 }}"
                                                max="{{ $loan->max_amount ?? 0 }}" class="w-full border rounded-lg px-3 py-2"
                                                placeholder="Enter amount">

                                            @error('requested_amount')
                                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    @endif

                                    <!-- PURPOSE -->
                                    <div class="mb-4">
                                        <label class="block font-bold mb-2">Purpose *</label>
                                        <textarea name="purpose" rows="4" required class="w-full border rounded-lg px-3 py-2"
                                            placeholder="Why do you need this loan?">{{ old('purpose') }}</textarea>
                                    </div>

                                    <!-- =========================
                         EMPLOYMENT STATUS (RADIO UI)
                    ========================= -->

                                    <div class="mb-4">

                                        <label class="block font-bold mb-3">
                                            Employment Status *
                                        </label>

                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

                                            <!-- Employed -->
                                            <label class="cursor-pointer">
                                                <input type="radio" name="employment_status" value="employed" class="hidden peer" {{ old('employment_status') == 'employed' ? 'checked' : '' }}>

                                                <div
                                                    class="border rounded-lg p-3 text-center peer-checked:border-green-500 peer-checked:bg-green-50 transition">
                                                    <div class="font-semibold">Employed</div>
                                                    <div class="text-xs text-gray-500">Full / Part time job</div>
                                                </div>
                                            </label>

                                            <!-- Self Employed -->
                                            <label class="cursor-pointer">
                                                <input type="radio" name="employment_status" value="self_employed" class="hidden peer" {{ old('employment_status') == 'self_employed' ? 'checked' : '' }}>

                                                <div
                                                    class="border rounded-lg p-3 text-center peer-checked:border-blue-500 peer-checked:bg-blue-50 transition">
                                                    <div class="font-semibold">Self Employed</div>
                                                    <div class="text-xs text-gray-500">Business / Freelance</div>
                                                </div>
                                            </label>

                                            <!-- Unemployed -->
                                            <label class="cursor-pointer">
                                                <input type="radio" name="employment_status" value="unemployed" class="hidden peer" {{ old('employment_status') == 'unemployed' ? 'checked' : '' }}>

                                                <div
                                                    class="border rounded-lg p-3 text-center peer-checked:border-red-500 peer-checked:bg-red-50 transition">
                                                    <div class="font-semibold">Unemployed</div>
                                                    <div class="text-xs text-gray-500">No current income</div>
                                                </div>
                                            </label>

                                        </div>

                                        @error('employment_status')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror

                                    </div>

                                    <div class="mb-4">
                                        <label class="block font-bold mb-2">Monthly Income (TZS)</label>
                                        <input type="number" name="monthly_income" class="w-full border rounded-lg px-3 py-2"
                                            placeholder="Income">
                                    </div>

                                    <!-- =========================
                                                 GUARANTOR
                                            ========================= -->
                                    <div class="bg-gray-50 rounded-lg p-4 mb-4">
                                        <h3 class="font-bold mb-3">Guarantor Details</h3>

                                        <input type="text" name="guarantor_name" placeholder="Full Name"
                                            class="w-full border rounded-lg px-3 py-2 mb-2">

                                        <input type="text" name="guarantor_phone" placeholder="Phone"
                                            class="w-full border rounded-lg px-3 py-2 mb-2">

                                        <input type="email" name="guarantor_email" placeholder="Email"
                                            class="w-full border rounded-lg px-3 py-2 mb-2">

                                        <input type="text" name="guarantor_address" placeholder="Address"
                                            class="w-full border rounded-lg px-3 py-2">
                                    </div>

                                    <!-- =========================
                         KYC SECTION (MODERN UI)
                    ========================= -->

                                    <div class="bg-blue-50 rounded-xl p-5 mb-6">

                                        <div class="flex items-center justify-between mb-4">
                                            <h3 class="font-bold text-lg">Identity (KYC)</h3>
                                            <span class="text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded-full">
                                                Required Verification
                                            </span>
                                        </div>

                                        <!-- GRID LAYOUT -->
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                            <!-- NIDA -->
                                            <div class="md:col-span-2">
                                                <label class="block text-sm font-semibold mb-1">NIDA Number *</label>
                                                <input type="text" name="nida_number" required
                                                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-300 focus:outline-none"
                                                    placeholder="e.g. 19990101-XXXX-XXXX">
                                            </div>

                                            <!-- PASSPORT -->
                                            <div>
                                                <label class="block text-sm font-semibold mb-1">Passport (Optional)</label>
                                                <input type="text" name="passport_number"
                                                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-300 focus:outline-none"
                                                    placeholder="Passport number">
                                            </div>

                                            <!-- REGION -->
                                            <div>
                                                <label class="block text-sm font-semibold mb-1">Region</label>
                                                <input type="text" name="region"
                                                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-300 focus:outline-none"
                                                    placeholder="e.g. Dar es Salaam">
                                            </div>

                                            <!-- DISTRICT -->
                                            <div>
                                                <label class="block text-sm font-semibold mb-1">District</label>
                                                <input type="text" name="district"
                                                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-300 focus:outline-none"
                                                    placeholder="e.g. Ilala">
                                            </div>

                                            <!-- ADDRESS (FULL WIDTH) -->
                                            <div class="md:col-span-2">
                                                <label class="block text-sm font-semibold mb-1">Full Physical Address *</label>
                                                <input type="text" name="address" required
                                                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-300 focus:outline-none"
                                                    placeholder="Street, House No, Area, City">
                                            </div>

                                        </div>

                                        <!-- HELP TEXT -->
                                        <p class="text-xs text-gray-500 mt-3">
                                            Ensure all details match your official identification documents.
                                        </p>

                                    </div>

                                    <!-- =========================
                         DOCUMENTS (SMART SELECTION)
                    ========================= -->

                                    <div class="bg-gray-50 rounded-xl p-5 mb-6">

                                        <div class="flex items-center justify-between mb-4">
                                            <h3 class="font-bold text-lg">Upload Identity Documents</h3>
                                            <span class="text-xs text-gray-500">Select at least 2 documents</span>
                                        </div>

                                        <!-- DOCUMENT TYPE SELECTION -->
                                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-5">

                                            <!-- NIDA -->
                                            <label class="cursor-pointer">
                                                <input type="checkbox" name="doc_types[]" value="nida" class="hidden peer">

                                                <div
                                                    class="border rounded-lg p-3 text-center peer-checked:border-blue-500 peer-checked:bg-blue-50 transition">
                                                    <div class="font-semibold text-sm">National ID</div>
                                                    <div class="text-xs text-gray-500">NIDA Card</div>
                                                </div>
                                            </label>

                                            <!-- PASSPORT -->
                                            <label class="cursor-pointer">
                                                <input type="checkbox" name="doc_types[]" value="passport" class="hidden peer">

                                                <div
                                                    class="border rounded-lg p-3 text-center peer-checked:border-green-500 peer-checked:bg-green-50 transition">
                                                    <div class="font-semibold text-sm">Passport</div>
                                                    <div class="text-xs text-gray-500">Travel ID</div>
                                                </div>
                                            </label>

                                            <!-- DRIVER LICENSE -->
                                            <label class="cursor-pointer">
                                                <input type="checkbox" name="doc_types[]" value="license" class="hidden peer">

                                                <div
                                                    class="border rounded-lg p-3 text-center peer-checked:border-purple-500 peer-checked:bg-purple-50 transition">
                                                    <div class="font-semibold text-sm">License</div>
                                                    <div class="text-xs text-gray-500">Driving Permit</div>
                                                </div>
                                            </label>

                                            <!-- CERTIFICATE -->
                                            <label class="cursor-pointer">
                                                <input type="checkbox" name="doc_types[]" value="certificate" class="hidden peer">

                                                <div
                                                    class="border rounded-lg p-3 text-center peer-checked:border-yellow-500 peer-checked:bg-yellow-50 transition">
                                                    <div class="font-semibold text-sm">Certificate</div>
                                                    <div class="text-xs text-gray-500">Any official doc</div>
                                                </div>
                                            </label>

                                        </div>

                                        <!-- FILE UPLOAD AREA -->
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                            <!-- NIDA FILE -->
                                            <div>
                                                <label class="block text-sm font-semibold mb-1">NIDA File</label>
                                                <input type="file" name="nida_scan" class="w-full border rounded-lg px-3 py-2 bg-white">
                                            </div>

                                            <!-- PASSPORT FILE -->
                                            <div>
                                                <label class="block text-sm font-semibold mb-1">Passport File</label>
                                                <input type="file" name="passport_scan" class="w-full border rounded-lg px-3 py-2 bg-white">
                                            </div>

                                            <!-- LICENSE FILE -->
                                            <div>
                                                <label class="block text-sm font-semibold mb-1">License File</label>
                                                <input type="file" name="license_scan" class="w-full border rounded-lg px-3 py-2 bg-white">
                                            </div>

                                            <!-- CERTIFICATE FILE -->
                                            <div>
                                                <label class="block text-sm font-semibold mb-1">Certificate File</label>
                                                <input type="file" name="certificate_scan"
                                                    class="w-full border rounded-lg px-3 py-2 bg-white">
                                            </div>

                                        </div>

                                        <!-- WARNING -->
                                        <p class="text-xs text-red-500 mt-3">
                                            You must select at least 2 document types before submitting.
                                        </p>

                                    </div>

                                    <!-- ACTIONS -->
                                    <div class="flex justify-end space-x-3">
                                        <a href="{{ route('debtor.loans.browse') }}" class="px-6 py-2 border rounded-lg">
                                            Cancel
                                        </a>

                                        <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-lg">
                                            Submit Application
                                        </button>
                                    </div>

                                </form>

                @else
                    <div class="p-4 bg-red-100 text-red-700 rounded-lg">
                        Loan not found
                    </div>
                @endif

            </div>
        </div>
    </div>
@endsection