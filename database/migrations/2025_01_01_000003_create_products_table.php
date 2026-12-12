<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type', 30)->default('Fashion');        // Sports / Fashion
            $table->string('badge', 30)->default('New');            // New / Best Seller
            $table->unsignedInteger('price');
            $table->unsignedInteger('stock')->default(0);
            $table->text('description')->nullable();
            $table->json('details')->nullable();                    // poin-poin detail produk
            $table->json('sizes')->nullable();
            $table->string('color')->nullable();
            $table->string('product_code')->nullable();
            $table->string('material')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_special')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'badge']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
