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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained(
                table: 'users',
                indexName: 'transaction_user_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('item_id')->constrained(
                table: 'items',
                indexName: 'transaction_item_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedBigInteger('price');
            $table->unsignedBigInteger('amount')->default(1);
            $table->string('snap_token')->nullable();
            $table->enum('status', ['Pending', 'In Book', 'Completed', 'Canceled', 'Overdue']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
