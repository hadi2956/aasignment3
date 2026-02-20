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
    $table->string('title');
    $table->string('isbn')->unique(); // ইউনিক হতে হবে [cite: 10, 30]
    $table->foreignId('category_id')->constrained('categories'); // ফরেন কি [cite: 11]
    $table->foreignId('author_id')->constrained('authors'); // ফরেন কি [cite: 12]
    $table->string('cover_image'); // ছবির পাথের জন্য [cite: 13]
    $table->text('description');
    $table->date('published_at');
    $table->timestamps();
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
