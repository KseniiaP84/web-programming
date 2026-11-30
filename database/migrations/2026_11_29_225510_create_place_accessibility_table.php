<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('place_accessibility', function (Blueprint $table) {
            $table->id();

            $table->foreignId('place_id')
                ->constrained('places')
                ->cascadeOnDelete();

            $table->foreignId('accessibility_feature_id')
                ->constrained('accessibility_features')
                ->cascadeOnDelete();

            $table->boolean('is_available')->default(false);
            $table->text('details')->nullable();

            $table->timestamps();

            $table->unique(['place_id', 'accessibility_feature_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('place_accessibility');
    }
};
