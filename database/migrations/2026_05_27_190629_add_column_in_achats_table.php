<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // First add all columns
        Schema::table('achats', function (Blueprint $table) {
            if (!Schema::hasColumn('achats', 'total_cbm')) {
                $table->double('total_cbm')->default(0.00)->after('shippment');
            }
            if (!Schema::hasColumn('achats', 'currency')) {
                $table->string('currency')->default('FG')->after('grand_total');
            }
            if (!Schema::hasColumn('achats', 'taux')) {
                $table->decimal('taux', 10, 2)->default(1.00)->after('currency');
            }
        });

        // Now populate data outside the Schema callback
        $achats = DB::table('achats')->get();
        
        foreach ($achats as $achat) {
            // Calculate total CBM from ligne_commandes
            $totalCbm = DB::table('ligne_commandes')
                ->join('products', 'ligne_commandes.product_id', '=', 'products.id')
                ->where('ligne_commandes.achat_id', $achat->id)
                ->sum(DB::raw('ligne_commandes.cartons * products.cbm'));
            
            // Update the achat record
            DB::table('achats')
                ->where('id', $achat->id)
                ->update([
                    'total_cbm' => $totalCbm ?: 0,
                    'currency' => $achat->currency ?? 'FG',
                    'taux' => $achat->taux ?? 1.00
                ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('achats', function (Blueprint $table) {
            if (Schema::hasColumn('achats', 'total_cbm')) {
                $table->dropColumn('total_cbm');
            }
            if (Schema::hasColumn('achats', 'currency')) {
                $table->dropColumn('currency');
            }
            if (Schema::hasColumn('achats', 'taux')) {
                $table->dropColumn('taux');
            }
        });
    }
};