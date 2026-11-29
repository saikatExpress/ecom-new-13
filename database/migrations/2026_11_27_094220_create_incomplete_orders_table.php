<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incomplete_orders', function (Blueprint $table) {
            $table->id();
            $table->string('request_key')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('phone_number');
            $table->string('shipping_address')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('utm_source')->nullable();
            $table->foreignId('customer_type_id')->nullable()->nullOnDelete()->constrained('customer_types');
            $table->foreignId('order_source_id')->nullable()->nullOnDelete()->constrained('order_sources');
            $table->foreignId('delivery_gateway_id')->nullable()->nullOnDelete()->constrained('delivery_gateways');
            $table->foreignId('payment_gateway_id')->nullable()->nullOnDelete()->constrained('payment_gateways');
            $table->decimal('delivery_charge', 10,2)->default(0.00);
            $table->string('status')->default('pending');
            $table->foreignId('converted_order_id')->nullable()->nullOnDelete()->constrained('orders');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incomplete_orders');
    }
};
