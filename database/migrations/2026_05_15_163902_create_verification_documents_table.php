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
    Schema::create('verification_documents', function (Blueprint $table) {
        $table->id();
        $table->foreignId('provider_profile_id')->constrained()->cascadeOnDelete();
        $table->enum('type', ['id_card', 'business_license', 'certificate', 'other']);
        $table->string('file_path');
        $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
        $table->text('admin_notes')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('verification_documents');
    }
};
