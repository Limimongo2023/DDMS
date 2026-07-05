<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        */
        User::updateOrCreate(
            ['email' => 'admin@ddms.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
                'phone' => '+255700000000',
                'address' => 'Dar es Salaam, Tanzania'
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | CREDITORS
        |--------------------------------------------------------------------------
        */
        User::updateOrCreate(
            ['email' => 'creditor@ddms.com'],
            [
                'name' => 'Creditor One',
                'password' => Hash::make('12345678'),
                'role' => 'creditor',
                'phone' => '+255761968232',
                'address' => 'Dar es Salaam',
                'is_verified' => 1
            ]
        );

        User::updateOrCreate(
            ['email' => 'malafyale@ddms.com'],
            [
                'name' => 'Malafyale Creditor',
                'password' => Hash::make('12345678'),
                'role' => 'creditor',
                'phone' => '+255782028232',
                'address' => 'Dar es Salaam',
                'is_verified' => 1
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | DEBT OFFICER
        |--------------------------------------------------------------------------
        */
        User::updateOrCreate(
            ['email' => 'officer@malafyale.com'],
            [
                'name' => 'Malafyale Debt Officer',
                'password' => Hash::make('12345678'),
                'role' => 'debt_officer',
                'phone' => '+255712345678',
                'address' => 'Dar es Salaam',
                'is_verified' => 1,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | DEBTORS (IMPORTANT FIX)
        |--------------------------------------------------------------------------
        */
        User::updateOrCreate(
            ['email' => 'debtor1@ddms.com'],
            [
                'name' => 'Debtor One',
                'password' => Hash::make('12345678'),
                'role' => 'debtor',
                'phone' => '+255700111111',
                'address' => 'Dar es Salaam'
            ]
        );

        User::updateOrCreate(
            ['email' => 'debtor2@ddms.com'],
            [
                'name' => 'Debtor Two',
                'password' => Hash::make('12345678'),
                'role' => 'debtor',
                'phone' => '+255615007498',
                'address' => 'Dar es Salaam'
            ]
        );

        User::updateOrCreate(
            ['email' => 'debtor3@ddms.com'],
            [
                'name' => 'Debtor Three',
                'password' => Hash::make('12345678'),
                'role' => 'debtor',
                'phone' => '+255700333333',
                'address' => 'Arusha'
            ]
        );
    }
}