<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('report_type', 100);
            $table->enum('format', ['pdf', 'excel', 'json'])->default('json');
            $table->longText('data');
            $table->date('report_date');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->unsignedBigInteger('generated_by');
            $table->string('file_path', 500)->nullable();
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('generated_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
                  
            // Indexes
            $table->index(['report_type', 'report_date']);
            $table->index('generated_by');
            $table->index('report_date');
            
            // Composite index
            $table->index(['report_type', 'start_date', 'end_date']);
            
            // MySQL JSON index for data field (MySQL 5.7+)
            // $table->index('data->>"$.total_amount"', 'idx_total_amount');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};