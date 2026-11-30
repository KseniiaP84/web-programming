<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('moderation_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('moderator_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('place_id')
                ->constrained('places')
                ->cascadeOnDelete();

            $table->string('action');
            $table->text('comment')->nullable();

            $table->timestamps();

            $table->index('moderator_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('moderation_logs');
    }
};
