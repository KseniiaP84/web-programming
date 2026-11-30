<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('places', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('name');
            $table->string('address');
            $table->string('city');
            $table->text('accessibility_description');

            $table->string('status')->default('pending');

            $table->timestamps();

            $table->index(['city', 'category_id']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};

