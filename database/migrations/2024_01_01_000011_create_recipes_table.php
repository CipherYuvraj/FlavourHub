<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->json('ingredients'); // stored as JSON array of strings
            $table->json('instructions'); // stored as JSON array of step strings
            $table->integer('cooking_time')->default(30); // in minutes
            $table->enum('difficulty', ['Easy', 'Medium', 'Hard'])->default('Easy');
            $table->string('cuisine_type')->default('International');
            $table->string('image')->nullable();
            $table->integer('likes_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
