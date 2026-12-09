<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cake_sizes', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('diameter_cm');
            $table->unsignedSmallInteger('portions');
            $table->unsignedInteger('price');
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cake_sizes');
    }
};
