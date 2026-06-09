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
        Schema::create('overdues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained(
                table: 'users',
                indexName: 'overdue_user_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('transaction_id')->constrained(
                table: 'transactions',
                indexName: 'overdue_transaction_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->unsignedBigInteger('price');
            $table->string('snap_token')->nullable();
            $table->enum('status', ['Pending', 'Completed']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('overdues');
    }
};
