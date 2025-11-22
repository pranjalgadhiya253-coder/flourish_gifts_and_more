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
        Schema::create('cart', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('product_id');
            $table->string('product_image');
            $table->string('product_type');
            $table->string('product_name');
            $table->string('product_price');
	        $table->string('brand_name')->nullable();
            $table->integer('quantity')->default(1);
            $table->timestamps();

            // Foreign Key
            $table->foreign('user_id')->references('id')->on('usersregister')->onDelete('cascade');
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart');
    }
};
