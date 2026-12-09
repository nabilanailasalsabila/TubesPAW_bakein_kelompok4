<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->enum('type', ['qris', 'transfer', 'tunai', 'debit']);
            $table->string('bank_name', 60)->nullable();
            $table->string('account_number', 40)->nullable();
            $table->string('account_name', 80)->nullable();
            $table->string('qris_image')->nullable();
            $table->boolean('for_online')->default(true);
            $table->boolean('for_pos')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
