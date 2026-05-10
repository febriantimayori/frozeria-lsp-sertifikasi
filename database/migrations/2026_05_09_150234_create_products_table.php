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
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('image')->nullable();

            $table->string('name');

            $table->string('unit');

            $table->integer('stock')->default(0);

            $table->integer('minimum_stock')->default(20);

            $table->decimal('selling_price', 12, 2);

            $table->decimal('purchase_price', 12, 2);

            $table->string('weight_size')->nullable();

            $table->string('storage_location')->nullable();

            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
