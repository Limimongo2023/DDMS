<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->enum('type', ['sms', 'email', 'system']);
            $table->string('title', 255);
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->string('related_entity_type', 50)->nullable();
            $table->unsignedBigInteger('related_entity_id')->nullable();
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
                  
            // Indexes
            $table->index(['user_id', 'is_read']);
            $table->index('type');
            $table->index('sent_at');
            $table->index(['user_id', 'sent_at']);
            
            // Composite index for unread notifications
            $table->index(['user_id', 'is_read', 'sent_at']);
            
            // MySQL partition by date for old notifications (optional)
            // $table->partitionBy('sent_at', INTERVAL 1 MONTH);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};