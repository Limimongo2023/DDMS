<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Loan;
use App\Models\User;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        $creditors = User::where('role', 'creditor')->get();

        if ($creditors->isEmpty()) {
            $this->command->warn('No creditors found. Run UserSeeder first.');
            return;
        }

        $creditor = $creditors->first();

        $loans = [

            /*
            |----------------------------------
            | MONEY LOAN 1
            |----------------------------------
            */
            [
                'creditor_id' => $creditor->id,
                'loan_type' => 'money',
                'min_amount' => 100000,
                'max_amount' => 1000000,
                'interest_rate' => 10,
                'repayment_period_days' => 30,
                'status' => 'active',
            ],

            /*
            |----------------------------------
            | MONEY LOAN 2
            |----------------------------------
            */
            [
                'creditor_id' => $creditor->id,
                'loan_type' => 'money',
                'min_amount' => 50000,
                'max_amount' => 500000,
                'interest_rate' => 12,
                'repayment_period_days' => 14,
                'status' => 'active',
            ],

            /*
            |----------------------------------
            | GOODS LOAN
            |----------------------------------
            */
            [
                'creditor_id' => $creditor->id,
                'loan_type' => 'goods',
                'goods_name' => 'Smartphone Loan',
                'goods_description' => 'High quality smartphone on installment',
                'goods_image' => null,
                'goods_price' => 800000,
                'interest_rate' => 8,
                'repayment_period_days' => 60,
                'status' => 'active',
            ],

        ];

        foreach ($loans as $loan) {
            Loan::create($loan);
        }

        $this->command->info('3 Loans created successfully (2 money + 1 goods).');
    }
}