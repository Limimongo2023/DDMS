<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LoanApplication;
use App\Models\Loan;
use App\Models\User;

class LoanApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $loan = Loan::first(); // make sure you have at least 1 loan
        $debtor1 = User::where('role', 'debtor')->first();
        $debtor2 = User::where('role', 'debtor')->skip(1)->first();
        $debtor3 = User::where('role', 'debtor')->skip(2)->first();

        if (!$loan || !$debtor1) {
            $this->command->warn('Missing loan or debtor users.');
            return;
        }

        $applications = [
            [
                'loan_id' => $loan->id,
                'debtor_id' => $debtor1->id,
                'requested_amount' => 500000,
                'total_paid' => 0,
                'current_balance' => 500000,
                'interest_rate' => 10,
                'interest_amount' => 50000,
                'total_due' => 550000,
                'status' => 'pending',
                'purpose' => 'Business expansion',

                'employment_status' => 'self_employed',
                'monthly_income' => 1200000,

                'guarantor_name' => 'John Doe',
                'guarantor_phone' => '0712345678',
                'guarantor_email' => 'john@example.com',
                'guarantor_address' => 'Dar es Salaam',

                'nida_number' => '19990101-0001-0001',
                'passport_number' => null,
                'region' => 'Dar es Salaam',
                'district' => 'Ilala',
                'address' => 'Buguruni Street',

                'doc_types' => ['nida', 'license'],
            ],

            [
                'loan_id' => $loan->id,
                'debtor_id' => $debtor2 ? $debtor2->id : $debtor1->id,
                'requested_amount' => 1000000,
                'total_paid' => 200000,
                'current_balance' => 800000,
                'interest_rate' => 12,
                'interest_amount' => 120000,
                'total_due' => 1120000,
                'status' => 'pending',
                'purpose' => 'School fees support',

                'employment_status' => 'employed',
                'monthly_income' => 2000000,

                'guarantor_name' => 'Mary James',
                'guarantor_phone' => '0755555555',
                'guarantor_email' => 'mary@example.com',
                'guarantor_address' => 'Mbezi Beach',

                'nida_number' => '19980101-0002-0002',
                'region' => 'Dar es Salaam',
                'district' => 'Kinondoni',
                'address' => 'Mikocheni',

                'doc_types' => ['nida', 'passport', 'certificate'],
            ],

            [
                'loan_id' => $loan->id,
                'debtor_id' => $debtor3 ? $debtor3->id : $debtor1->id,
                'requested_amount' => 200000,
                'total_paid' => 0,
                'current_balance' => 200000,
                'interest_rate' => 8,
                'interest_amount' => 16000,
                'total_due' => 216000,
                'status' => 'pending',
                'rejection_reason' => 'Insufficient income proof',
                'purpose' => 'Emergency medical expenses',

                'employment_status' => 'unemployed',
                'monthly_income' => 0,

                'guarantor_name' => null,
                'guarantor_phone' => null,

                'nida_number' => '19970101-0003-0003',
                'region' => 'Arusha',
                'district' => 'Arusha City',
                'address' => 'Sokon Street',

                'doc_types' => ['nida'],
            ],
        ];

        foreach ($applications as $data) {
            LoanApplication::create($data);
        }

        $this->command->info('3 Loan applications seeded successfully.');
    }
}