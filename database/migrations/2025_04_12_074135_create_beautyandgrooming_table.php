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
        Schema::create('beautyandgrooming', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('name');
            $table->string('price');
            $table->text('details');
            $table->text('items');
	        $table->integer('pieces_in_stock')->nullable();
            $table->string('categories');
            $table->string('tags');
            $table->string('brand');
            $table->string('theme');
            $table->text('size');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beautyandgrooming');
    }
};
