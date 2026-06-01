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
    Schema::create('reservations', function (Blueprint $table) {
        $table->id();
        $table->string('ref_code')->unique();
        $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
        $table->foreignId('provider_id')->constrained('users')->cascadeOnDelete();
        $table->foreignId('service_id')->constrained()->cascadeOnDelete();
        $table->dateTime('event_date');
        $table->string('event_address');
        $table->unsignedInteger('guest_count')->nullable();
        $table->decimal('total_price', 10, 2);
        $table->enum('status', [
            'pending', 'accepted', 'rejected',
            'confirmed', 'completed', 'cancelled'
        ])->default('pending');
        $table->enum('payment_method', ['online', 'cash', 'face_to_face'])->default('cash');
        $table->text('notes')->nullable();
        $table->text('cancellation_reason')->nullable();
        $table->timestamp('confirmed_at')->nullable();
        $table->timestamp('completed_at')->nullable();
        $table->timestamp('cancelled_at')->nullable();
        $table->timestamps();

        $table->index(['client_id', 'status']);
        $table->index(['provider_id', 'status']);
        $table->index('event_date');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
