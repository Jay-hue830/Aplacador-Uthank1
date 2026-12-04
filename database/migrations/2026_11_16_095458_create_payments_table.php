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
        Schema::create('payments', function (Blueprint $table) {
              $table->id();
              $table->foreignId('loan_id')->references('id')->on('loans');
              $table->date('payment_date');
              $table->string('or_no');
              $table->string('payee');
              $table->unsignedBigInteger('receipt_no')->nullable()->unique();
              $table->dateTime('paid_at')->nullable();
              $table->string('method')->nullable();//gcash, cash, maya, bank transfer
              $table->decimal('amount', 12, 2);
              $table->string('payor')->nullable();
              $table->timestamps();
              });
        // Schema::create('payments', function (Blueprint $table) {
        //     $table->id();
        //     $table->integer('receipt_no')->unique();
        //     $table->datetime('paid_at');
        //     $table->string('method');//gcash, cash, maya, bank transfer
        //     $table->decimal('amount', 10,2);
        //     $table->string('payor');
        //     $table->timestamps();
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
