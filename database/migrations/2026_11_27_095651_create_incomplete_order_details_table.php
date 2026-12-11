<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('incomplete_order_details')) {
            Schema::create('incomplete_order_details', function (Blueprint $table) {
                $table->id();
                // Foreign ID Section
                $table->foreignId('incomplete_order_id')->constrained('incomplete_orders')->cascadeOnDelete()->cascadeOnUpdate();
                $table->foreignId('product_id')->nullable()->nullOnDelete()->constrained('products')->cascadeOnUpdate();
                $table->foreignId('product_variant_id')->nullable()->nullOnDelete()->constrained('product_variants')->cascadeOnUpdate();
                // Foreign ID Section

                // Product Section
                $table->string('product_name');
                $table->string('product_sku')->nullable();
                $table->string('product_img_path')->nullable();
                // Product Section

                // Variant Snapshot Section
                $table->string('variant_name')->nullable();
                $table->string('variant_sku')->nullable();
                $table->json('variant_options')->nullable();
                // Variant Snapshot Section

                // Quantity Section
                $table->unsignedInteger('quantity')->default(1);
                // Quantity Section

                // Price Section
                $table->decimal('buy_price', 20, 2)->default(0);
                $table->decimal('mrp', 20, 2)->default(0);
                $table->decimal('sell_price', 20, 2)->default(0);
                $table->decimal('discount', 20, 2)->default(0);
                // Price Section

                // Index Section
                $table->index('product_id');
                $table->index('product_variant_id');
                $table->index(['product_id']);
                $table->index(['product_variant_id']);
                // Index Section

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('incomplete_order_details');
    }
};
