<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0673_cash', function (Blueprint $table) {
            $table->id();
            $table->string('payer_name');
            $table->date('issued_on')->nullable();
            $table->string('money_state');
            $table->boolean('receipt_sent')->default(false);
            $table->boolean('approved_flag')->default(false);
            $table->text('money_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0673_cash');
    }
};
