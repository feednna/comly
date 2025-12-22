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
        Schema::create('case_filter_tags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_filter_id')->constrained('case_filters')->cascadeOnDelete();
            $table->string('name');
            $table->string('link');
            $table->boolean('active')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_filter_tags');
    }
};
