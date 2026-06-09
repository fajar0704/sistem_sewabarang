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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('category_id')->constrained(
                table: 'categories', 
                indexName: 'items_category_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('quantity');
            $table->unsignedBigInteger('price');
            $table->string('foto')->default('noimage.jpeg');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
