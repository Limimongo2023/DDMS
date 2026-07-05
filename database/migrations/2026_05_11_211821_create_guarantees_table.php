<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guarantees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('loan_application_id');
            $table->enum('guarantee_type', ['asset', 'property', 'vehicle', 'land', 'other']);
            $table->string('title', 255);
            $table->text('description');
            $table->decimal('estimated_value', 15, 2);
            $table->string('document_path', 500)->nullable();
            $table->string('location', 255)->nullable();
            $table->enum('status', ['pending_verification', 'verified', 'rejected', 'released'])->default('pending_verification');
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('loan_application_id')
                  ->references('id')
                  ->on('loan_applications')
                  ->onDelete('cascade');
                  
            $table->foreign('verified_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
                  
            // Indexes
            $table->index(['loan_application_id', 'status']);
            $table->index('guarantee_type');
            $table->index('status');
            
            // Composite indexes
            $table->index(['status', 'verified_at']);
            
            // MySQL spatial index for location
            if (DB::connection()->getPdo()->getAttribute(PDO::ATTR_SERVER_VERSION) >= 5.7) {
                // $table->point('coordinates')->nullable();
                // $table->spatialIndex('coordinates');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guarantees');
    }
};