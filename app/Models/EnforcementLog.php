<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add enforcement fields to loan_applications table first
        Schema::table('loan_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('loan_applications', 'last_reminder_sent_at')) {
                $table->timestamp('last_reminder_sent_at')->nullable();
            }
            if (!Schema::hasColumn('loan_applications', 'reminder_count')) {
                $table->integer('reminder_count')->default(0);
            }
            if (!Schema::hasColumn('loan_applications', 'final_notice_sent_at')) {
                $table->timestamp('final_notice_sent_at')->nullable();
            }
            if (!Schema::hasColumn('loan_applications', 'enforcement_status')) {
                $table->string('enforcement_status')->default('normal');
            }
        });
        
        // Create enforcement_logs table
        Schema::create('enforcement_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_application_id')->constrained()->onDelete('cascade');
            $table->foreignId('debtor_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('officer_id')->constrained('users')->onDelete('cascade');
            $table->string('reminder_type'); // normal, warning, final, escalation
            $table->string('status'); // sent, failed
            $table->text('message_content');
            $table->text('response')->nullable();
            $table->timestamp('sent_at');
            $table->timestamps();
            
            $table->index(['loan_application_id', 'reminder_type']);
            $table->index(['debtor_id', 'status']);
            $table->index('sent_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enforcement_logs');
        
        Schema::table('loan_applications', function (Blueprint $table) {
            $table->dropColumn([
                'last_reminder_sent_at',
                'reminder_count',
                'final_notice_sent_at',
                'enforcement_status'
            ]);
        });
    }
};