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
        Schema::create('couriers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('delivery_boy_id')->nullable(); 
            $table->string('courier_name');
            $table->string('otp')->unique();
            $table->date('expected_delivery');
            $table->string('status')->default('Shipped');
            $table->boolean('is_received')->default(false);
            $table->boolean('user_available')->default(true);
            $table->boolean('is_return')->default(false);
            $table->text('return_reason')->nullable();
            $table->timestamp('returned_at')->nullable();
            $table->timestamp('user_unavailable_at')->nullable();
	        $table->timestamp('received_at')->nullable();
            $table->timestamps();

            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->foreign('delivery_boy_id')->references('id')->on('delivery_boys')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('couriers');
    }
};
