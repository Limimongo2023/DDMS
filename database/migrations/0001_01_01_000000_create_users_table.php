<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('email', 191)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['admin', 'debt_officer', 'creditor', 'debtor'])->default('debtor');
            $table->string('phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->unsignedBigInteger('assigned_officer_id')->nullable();
            $table->rememberToken();
            $table->timestamps();
            
            // Foreign key constraint
            $table->foreign('assigned_officer_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
                  
            // Indexes for performance
            $table->index('role');
            $table->index('email');
            $table->index(['role', 'assigned_officer_id']);
        });
        
        // Add fulltext index for search (MySQL specific)
        DB::statement('ALTER TABLE users ADD FULLTEXT fulltext_index (name, email, phone)');
        
        Schema::table('users', function (Blueprint $table) {
            // Add reset token column
            if (!Schema::hasColumn('users', 'reset_token')) {
                $table->string('reset_token')->nullable()->after('remember_token');
            }
            // Add token expiration
            if (!Schema::hasColumn('users', 'reset_token_expires_at')) {
                $table->timestamp('reset_token_expires_at')->nullable()->after('reset_token');
            }
        });
          Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_verified')->default(false)->after('role');
            $table->timestamp('verified_at')->nullable()->after('is_verified');
            $table->text('verification_notes')->nullable()->after('verified_at');
            $table->foreignId('verified_by')->nullable()->after('verification_notes')->constrained('users')->onDelete('set null');
            
            // Add indexes
            $table->index('is_verified');
            $table->index(['role', 'is_verified']);
        });
         // Update existing records
        \DB::table('users')
            ->where('role', 'creditor')
            ->where('is_verified', false)
            ->update(['is_verified' => true, 'verified_at' => now()]);
            
        \DB::table('users')
            ->where('role', 'admin')
            ->where('email', 'admin@ddms.com')
            ->update(['is_verified' => true, 'verified_at' => now()]);
            
        \DB::table('users')
            ->where('role', 'debtor')
            ->where('is_verified', false)
            ->update(['is_verified' => true, 'verified_at' => now()]);
    
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['reset_token', 'reset_token_expires_at']);
        });
        
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropColumn(['is_verified', 'verified_at', 'verification_notes', 'verified_by']);
        });
    }
};
