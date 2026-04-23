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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->string('author');
            $table->string('subject');
            $table->string('class'); // e.g., B.Tech - 2nd Year
            $table->string('college');
            $table->decimal('price', 10, 2)->nullable(); // NULL for free books
            $table->longText('description');
            $table->string('condition'); // Like New, Good, Fair, Poor
            $table->longText('photo'); // Base64 encoded image
            $table->string('status')->default('Available'); // Available, Sold, Removed
            $table->timestamps();
            
            // Indexes for common queries
            $table->index('user_id');
            $table->index('status');
            $table->fullText(['title', 'author', 'subject']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
