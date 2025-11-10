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
        Schema::create('accounts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->decimal('balance', 10, 2)->default(0);
            $table->string('account_type');
            $table->string('status');
            $table->string('currency');
            $table->uuid('user_id');
            $table->uuid('merchant_id')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('merchant_id')->references('id')->on('merchants')->onDelete('set null');
            
            // Index pour améliorer les performances des requêtes
            $table->index(['user_id', 'status']);
            $table->index(['merchant_id', 'status']);
            $table->index('account_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
