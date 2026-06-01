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
    Schema::create('services', function (Blueprint $table) {
        $table->id();
        $table->foreignId('provider_profile_id')->constrained()->cascadeOnDelete();
        $table->foreignId('category_id')->constrained()->cascadeOnDelete();
        $table->string('title');
        $table->text('description');
        $table->decimal('price', 10, 2)->nullable();
        $table->enum('pricing_type', ['fixed', 'hourly', 'package', 'on_request'])->default('fixed');
        $table->unsignedInteger('duration_hours')->nullable();
        $table->unsignedInteger('max_guests')->nullable();
        $table->text('cancellation_policy')->nullable();
        $table->json('gallery')->nullable();
        $table->string('video_url')->nullable();
        $table->json('tags')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();

        $table->index(['category_id', 'is_active']);
        $table->index('price');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};