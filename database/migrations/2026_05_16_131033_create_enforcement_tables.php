<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. ENFORCEMENT FIELDS (SAFE ADD TO EXISTING TABLE)
        |--------------------------------------------------------------------------
        */
        if (!Schema::hasColumn('loan_applications', 'reminder_count')) {
            Schema::table('loan_applications', function (Blueprint $table) {
                $table->integer('reminder_count')->default(0)->after('enforcement_status');
                $table->timestamp('last_reminder_sent_at')->nullable()->after('reminder_count');
                $table->timestamp('final_notice_sent_at')->nullable()->after('last_reminder_sent_at');

                $table->enum('enforcement_status', [
                    'normal',
                    'warning',
                    'critical',
                    'escalated'
                ])->default('normal')->after('final_notice_sent_at');

                $table->index('enforcement_status');
            });
        }

        /*
        |--------------------------------------------------------------------------
        | 2. ENFORCEMENT LOGS TABLE (AUDIT TRAIL)
        |--------------------------------------------------------------------------
        */
        if (!Schema::hasTable('enforcement_logs')) {
            Schema::create('enforcement_logs', function (Blueprint $table) {
                $table->id();

                $table->foreignId('loan_application_id')
                    ->constrained('loan_applications')
                    ->onDelete('cascade');

                $table->foreignId('debtor_id')
                    ->constrained('users')
                    ->onDelete('cascade');

                $table->foreignId('officer_id')
                    ->constrained('users')
                    ->onDelete('cascade');

                $table->enum('reminder_type', [
                    'normal',
                    'warning',
                    'final',
                    'escalation'
                ]);

                $table->enum('status', [
                    'sent',
                    'failed'
                ])->default('sent');

                $table->text('message_content');
                $table->text('response')->nullable();

                $table->timestamp('sent_at')->useCurrent();

                $table->timestamps();

                /*
                |-----------------------------
                | INDEXES (FAST REPORTING)
                |-----------------------------
                */
                $table->index(['loan_application_id', 'reminder_type']);
                $table->index(['debtor_id', 'status']);
                $table->index(['officer_id', 'status']);
                $table->index('sent_at');
            });
        }
    }

    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | SAFE ROLLBACK
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('enforcement_logs')) {
            Schema::dropIfExists('enforcement_logs');
        }

        Schema::table('loan_applications', function (Blueprint $table) {
            if (Schema::hasColumn('loan_applications', 'reminder_count')) {
                $table->dropColumn([
                    'reminder_count',
                    'last_reminder_sent_at',
                    'final_notice_sent_at',
                    'enforcement_status'
                ]);
            }
        });
    }
};