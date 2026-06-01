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
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('reservation_id')->constrained()->cascadeOnDelete();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->decimal('amount', 10, 2);
        $table->string('currency', 3)->default('MAD');
        $table->enum('status', ['pending', 'paid', 'refunded', 'failed'])->default('pending');
        $table->enum('method', ['stripe', 'cash', 'face_to_face'])->default('cash');
        $table->string('transaction_id')->nullable()->unique();
        $table->string('stripe_payment_intent_id')->nullable();
        $table->json('stripe_metadata')->nullable();
        $table->string('invoice_path')->nullable();
        $table->timestamp('paid_at')->nullable();
        $table->timestamps();

        $table->index(['reservation_id', 'status']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
