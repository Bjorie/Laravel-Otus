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

        Schema::dropIfExists('orders');
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->bigInteger('user_id')->unsigned();
            $table->foreign('user_id')->references('id')->on('users');
            $table->decimal('total_amount', 10, 2)->default(0.00);
            $table->string(column: 'delivery_address');
            $table->string(column: 'comment_order'); 
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string(column: 'name');
            $table->decimal('price', 10, 2)->default(0.00);

        });

        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('product_id')->unsigned();
            $table->string(column: 'name');
            $table->string(column: 'value');
            $table->enum('type', ['integer', 'string','boolen']);
            $table->index('product_id');

        });

        Schema::create('baskets', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->bigInteger('order_id')->unsigned();
            $table->foreign('order_id')->references('id')->on('orders');
            $table->string(column: 'name');
            $table->bigInteger('product_id')->unsigned();
            $table->foreign('product_id')->references('id')->on('products');
            $table->decimal('price', 10, 2)->default(0.00);
            $table->decimal('price_with_discount', 10, 2)->default(0.00);
            $table->integer(column: 'quantity');
            $table->index(['order_id','product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
        Schema::dropIfExists('properties');
        Schema::dropIfExists('baskets');
    }
};
