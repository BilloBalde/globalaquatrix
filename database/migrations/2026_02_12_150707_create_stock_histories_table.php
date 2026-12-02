<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_stock_histories_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('stock_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->onDelete('cascade');
            $table->string('type');               // sale, expense, purchase, ...
            $table->double('amount', 20, 2);            // montant signé (+ entrée, – sortie)
            $table->double('dispo_before', 20, 2)->default(0);
            $table->double('dispo_after', 20, 2)->default(0);
            $table->string('reference')->unique(); // ex: sale_12, expense_5, purchase_3
            $table->timestamps();

            $table->index(['store_id', 'type', 'reference']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('stock_histories');
    }
};