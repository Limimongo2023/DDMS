<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_applications', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | RELATIONS
            |--------------------------------------------------------------------------
            */
            $table->unsignedBigInteger('loan_id');
            $table->unsignedBigInteger('debtor_id');

            /*
            |--------------------------------------------------------------------------
            | LOAN CORE FINANCIAL DATA
            |--------------------------------------------------------------------------
            */
            $table->decimal('requested_amount', 15, 2);

            $table->decimal('total_paid', 15, 2)->default(0);
            $table->decimal('current_balance', 15, 2)->default(0);

            $table->decimal('interest_rate', 5, 2)->nullable();
            $table->decimal('interest_amount', 15, 2)->nullable();
            $table->decimal('total_due', 15, 2)->nullable();

            /*
            |--------------------------------------------------------------------------
            | APPLICATION STATUS
            |--------------------------------------------------------------------------
            */
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'disbursed',
                'active',
                'completed',
                'defaulted'
            ])->default('pending');

            $table->text('purpose')->nullable();

            /*
            |--------------------------------------------------------------------------
            | REPAYMENT SCHEDULE
            |--------------------------------------------------------------------------
            */
            $table->date('disbursement_date')->nullable();
            $table->date('due_date')->nullable();
            $table->integer('repayment_period_days')->nullable();

            /*
            |--------------------------------------------------------------------------
            | REJECTION DATA
            |--------------------------------------------------------------------------
            */
            $table->text('rejection_reason')->nullable();

            /*
            |--------------------------------------------------------------------------
            | EMPLOYMENT (RISK ANALYSIS)
            |--------------------------------------------------------------------------
            */
            $table->enum('employment_status', [
                'employed',
                'self_employed',
                'unemployed'
            ])->nullable();

            $table->decimal('monthly_income', 15, 2)->nullable();

            /*
            |--------------------------------------------------------------------------
            | GUARANTOR INFO
            |--------------------------------------------------------------------------
            */
            $table->string('guarantor_name')->nullable();
            $table->string('guarantor_phone')->nullable();
            $table->string('guarantor_email')->nullable();
            $table->text('guarantor_address')->nullable();

            /*
            |--------------------------------------------------------------------------
            | KYC (IDENTITY VERIFICATION)
            |--------------------------------------------------------------------------
            */
            $table->string('nida_number')->nullable();
            $table->string('passport_number')->nullable();
            $table->string('region')->nullable();
            $table->string('district')->nullable();
            $table->text('address')->nullable();

            /*
            |--------------------------------------------------------------------------
            | DOCUMENT TYPES (FROM YOUR CHECKBOX UI)
            |--------------------------------------------------------------------------
            */
            $table->json('doc_types')->nullable();

            /*
            |--------------------------------------------------------------------------
            | FILE UPLOADS (KYC DOCUMENTS)
            |--------------------------------------------------------------------------
            */
            $table->string('nida_scan')->nullable();
            $table->string('passport_scan')->nullable();
            $table->string('license_scan')->nullable();
            $table->string('certificate_scan')->nullable();

            /*
            |--------------------------------------------------------------------------
            | DOCUMENT FLAGS (FAST CHECKING)
            |--------------------------------------------------------------------------
            */
            $table->boolean('has_nida')->default(false);
            $table->boolean('has_passport')->default(false);
            $table->boolean('has_license')->default(false);
            $table->boolean('has_certificate')->default(false);

            /*
            |--------------------------------------------------------------------------
            | TRACKING / SMS SYSTEM
            |--------------------------------------------------------------------------
            */
            $table->timestamp('last_reminder_sent_at')->nullable();
            $table->timestamp('final_notice_sent_at')->nullable();
            $table->integer('reminder_count')->default(0);
            $table->string('enforcement_status')->default('normal');

            /*
            |--------------------------------------------------------------------------
            | INTERNAL CONTROL (NEW)
            |--------------------------------------------------------------------------
            */
            $table->boolean('kyc_verified')->default(false);
            $table->boolean('guarantor_verified')->default(false);
            $table->decimal('risk_score', 5, 2)->nullable();

            /*
            |--------------------------------------------------------------------------
            | TIMESTAMPS
            |--------------------------------------------------------------------------
            */
            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | FOREIGN KEYS
            |--------------------------------------------------------------------------
            */
            $table->foreign('loan_id')
                ->references('id')
                ->on('loans')
                ->onDelete('cascade');

            $table->foreign('debtor_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            /*
            |--------------------------------------------------------------------------
            | INDEXES (OPTIMIZED FOR REAL LOAN SYSTEM)
            |--------------------------------------------------------------------------
            */
            $table->index(['loan_id', 'status']);
            $table->index(['debtor_id', 'status']);
            $table->index('status');
            $table->index('due_date');
            $table->index('enforcement_status');
            $table->index(['status', 'created_at']);
            $table->index('kyc_verified');
            $table->index('guarantor_verified');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_applications');
    }
};