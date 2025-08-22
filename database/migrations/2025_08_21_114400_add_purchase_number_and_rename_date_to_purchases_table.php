<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            // Add purchase_number field without unique constraint first
            $table->string('purchase_number')->nullable()->after('id');
            
            // Rename order_date to purchase_date
            $table->renameColumn('order_date', 'purchase_date');
        });

        // Populate purchase_number for existing records
        $purchases = DB::table('purchases')->get();
        foreach ($purchases as $purchase) {
            $purchaseNumber = 'PUR-' . date('Y') . '-' . str_pad($purchase->id, 6, '0', STR_PAD_LEFT);
            DB::table('purchases')
                ->where('id', $purchase->id)
                ->update(['purchase_number' => $purchaseNumber]);
        }

        // Now add unique constraint
        Schema::table('purchases', function (Blueprint $table) {
            $table->string('purchase_number')->unique()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            // Remove unique constraint first
            $table->dropUnique(['purchase_number']);
            
            // Remove purchase_number field
            $table->dropColumn('purchase_number');
            
            // Rename purchase_date back to order_date
            $table->renameColumn('purchase_date', 'order_date');
        });
    }
};
