<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('product_views', function (Blueprint $table) {
            $table->id();

            $table->foreignId('catalog_product_id')
                ->constrained('catalog_products')
                ->cascadeOnDelete();

            // OJO: tu tabla es "usuarios"
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 255)->nullable();

            $table->timestamps();

            $table->index(['catalog_product_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_views');
    }
};