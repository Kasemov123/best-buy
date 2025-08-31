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
        // First, check if the coupons table exists
        if (Schema::hasTable('coupons')) {
            // Clear any carts with coupon references
            DB::table('carts')->update(['coupon_id' => null]);
            
            // Create a test coupon if it doesn't exist
            $coupon = DB::table('coupons')->where('code', 'TEST20')->first();
            if (!$coupon) {
                DB::table('coupons')->insert([
                    'code' => 'TEST20',
                    'type' => 'percentage',
                    'value' => 20,
                    'min_order_amount' => null,
                    'max_uses' => null,
                    'used_times' => 0,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to do anything in down migration
    }
};