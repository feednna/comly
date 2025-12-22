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
        Schema::create('home_news_tags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('news_id')->constrained('home_news')->onDelete('cascade');
            $table->string('title');
            $table->boolean('green')->default(false);
            $table->integer('sort')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_news_tags');
    }
};
