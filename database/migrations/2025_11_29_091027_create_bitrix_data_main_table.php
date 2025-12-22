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
        Schema::create('bitrix_data_main', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('breadcrumbs_title');
            $table->string('breadcrumbs_title_mobile');
            $table->string('breadcrumbs_url');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bitrix_data_main');
    }
};
