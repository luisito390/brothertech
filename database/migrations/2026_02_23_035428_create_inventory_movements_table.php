<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('catalog_product_id')
                ->constrained('catalog_products')
                ->cascadeOnDelete();

            // in=entrada, out=salida, adjust=ajuste
            $table->enum('type', ['in', 'out', 'adjust']);

            $table->unsignedInteger('qty');

            $table->timestamp('occurred_at')->useCurrent();

            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('usuarios')->nullOnDelete();

            $table->string('note', 255)->nullable();

            $table->timestamps();

            $table->index(['occurred_at']);
            $table->index(['catalog_product_id', 'occurred_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_movements');
    }
};