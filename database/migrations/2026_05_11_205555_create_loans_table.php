<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('creditor_id');
            $table->enum('loan_type', ['money', 'goods'])->default('money');
            
            // Money loan fields
            $table->decimal('min_amount', 15, 2)->nullable()->check('min_amount >= 0');
            $table->decimal('max_amount', 15, 2)->nullable()->check('max_amount > min_amount');
            
            // Goods loan fields
            $table->string('goods_name', 255)->nullable();
            $table->text('goods_description')->nullable();
            $table->string('goods_image', 500)->nullable();
            $table->decimal('goods_price', 15, 2)->nullable()->check('goods_price >= 0');
            
            // Common fields
            $table->decimal('interest_rate', 5, 2)->default(0);
            $table->integer('repayment_period_days')->unsigned();
            $table->enum('status', ['active', 'closed', 'pending'])->default('active');
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('creditor_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
                  
            // MySQL indexes for better query performance
            $table->index(['creditor_id', 'status']);
            $table->index('loan_type');
            $table->index('status');
            
            // Composite index for common queries
            $table->index(['loan_type', 'status', 'created_at']);
            
            // MySQL specific - spatial index for location-based queries
            // $table->point('location')->nullable();
            // $table->spatialIndex('location');
        });
        
        // Add check constraint for money loans (MySQL 8.0+)
        if (DB::connection()->getPdo()->getAttribute(PDO::ATTR_SERVER_VERSION) >= 8.0) {
            DB::statement('ALTER TABLE loans ADD CONSTRAINT check_loan_amounts CHECK (
                (loan_type = "money" AND min_amount IS NOT NULL AND max_amount IS NOT NULL) OR
                (loan_type = "goods" AND goods_name IS NOT NULL AND goods_price IS NOT NULL)
            )');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};