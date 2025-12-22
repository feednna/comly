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
        Schema::create('home_second', function (Blueprint $table) {
            $table->id();
            $table->json('lines')->nullable();
            $table->json('lines_mob')->nullable();
            $table->string('digit_png')->nullable();
            $table->string('digit_svg')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_second');
    }
};
