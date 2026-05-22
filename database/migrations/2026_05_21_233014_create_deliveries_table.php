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
    Schema::create('deliveries', function (Blueprint $table) {
        $table->id();
        // CETTE LIGNE EST CRUCIALE :
        $table->foreignId('subscription_id')->constrained()->onDelete('cascade');
        
        $table->date('delivery_date');
        $table->string('status')->default('pending'); // pending, shipped, delivered
        $table->string('tracking_number')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
