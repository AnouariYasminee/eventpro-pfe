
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
    Schema::create('publications', function (Blueprint $table) {
        $table->id();
        $table->foreignId('provider_profile_id')->constrained()->cascadeOnDelete();

        // FK nullable — syntaxe correcte pour MySQL
        $table->unsignedBigInteger('category_id')->nullable();
        $table->unsignedBigInteger('service_id')->nullable();

        $table->text('caption')->nullable();
        $table->json('media')->nullable();
        $table->enum('media_type', ['image', 'video', 'carousel'])->default('image');
        $table->enum('status', ['pending', 'approved', 'rejected', 'flagged'])->default('pending');
        $table->boolean('ai_moderated')->default(false);
        $table->text('ai_moderation_notes')->nullable();
        $table->unsignedInteger('likes_count')->default(0);
        $table->unsignedInteger('comments_count')->default(0);
        $table->unsignedInteger('views_count')->default(0);
        $table->timestamps();

        // FK déclarées séparément après les colonnes
        $table->foreign('category_id')
              ->references('id')->on('categories')
              ->nullOnDelete();

        $table->foreign('service_id')
              ->references('id')->on('services')
              ->nullOnDelete();

        $table->index(['status', 'created_at']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};

