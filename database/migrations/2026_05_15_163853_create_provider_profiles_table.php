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
    Schema::create('provider_profiles', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('business_name');
        $table->text('bio')->nullable();
        $table->string('city')->nullable();
        $table->text('address')->nullable();
        $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
        $table->decimal('rating_avg', 3, 2)->default(0);
        $table->unsignedInteger('review_count')->default(0);
        $table->decimal('min_price', 10, 2)->nullable();
        $table->decimal('max_price', 10, 2)->nullable();
        $table->string('website')->nullable();
        $table->json('social_links')->nullable();
        $table->boolean('is_featured')->default(false);
        $table->text('rejection_reason')->nullable();
        $table->timestamps();

        $table->index(['city', 'status']);
        $table->index('rating_avg');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('provider_profiles');
    }
};
