<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->increments('variant_id');
            $table->unsignedInteger('product_id');
            $table->foreign('product_id')->references('product_id')->on('products')->cascadeOnDelete();
            $table->unsignedInteger('size_id');
            $table->foreign('size_id')->references('size_id')->on('sizes')->restrictOnDelete();
            $table->string('variant_name', 100)->nullable();
            $table->string('color', 50)->nullable();
            $table->string('sku', 50);
            $table->decimal('price', 12, 2);
            $table->integer('stock')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
