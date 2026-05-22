<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('subscriptions', function (Blueprint $table) {
        $table->id();
        // CETTE LIGNE EST INDISPENSABLE :
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
        
        $table->foreignId('box_id')->constrained();
        $table->enum('status', ['active', 'paused', 'cancelled'])->default('active');
        $table->date('next_delivery_at');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
