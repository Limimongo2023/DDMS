<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repayments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_application_id')->constrained()->onDelete('cascade');
            $table->decimal('amount_paid', 15, 2);
            $table->decimal('remaining_balance', 15, 2);
            $table->date('payment_date');
            $table->enum('status', ['on_time', 'late', 'partial', 'completed'])->default('partial');
            $table->text('notes')->nullable();
            $table->string('payment_reference')->nullable();
            $table->foreignId('recorded_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            
            $table->index(['loan_application_id', 'payment_date']);
            $table->index('status');
        });
        
        // Add balance fields to loan_applications
        Schema::table('loan_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('loan_applications', 'current_balance')) {
                $table->decimal('current_balance', 15, 2)->nullable()->after('requested_amount');
            }
            if (!Schema::hasColumn('loan_applications', 'total_paid')) {
                $table->decimal('total_paid', 15, 2)->default(0)->after('current_balance');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repayments');
        
        Schema::table('loan_applications', function (Blueprint $table) {
            $table->dropColumn(['current_balance', 'total_paid']);
        });
    }
};