<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop existing columns if they exist as strings
            if (Schema::hasColumn('orders', 'shipping_method')) {
                $table->dropColumn('shipping_method');
            }
            if (Schema::hasColumn('orders', 'payment_method')) {
                $table->dropColumn('payment_method');
            }
            
            // Add foreign key columns
            if (!Schema::hasColumn('orders', 'shipping_method_id')) {
                $table->unsignedBigInteger('shipping_method_id')->nullable();
                $table->foreign('shipping_method_id')->references('id')->on('shipping_methods');
            }
            if (!Schema::hasColumn('orders', 'payment_method_id')) {
                $table->unsignedBigInteger('payment_method_id')->nullable();
                $table->foreign('payment_method_id')->references('id')->on('payment_methods');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['shipping_method_id']);
            $table->dropForeign(['payment_method_id']);
            $table->dropColumn(['shipping_method_id', 'payment_method_id']);
            $table->string('shipping_method')->nullable();
            $table->string('payment_method')->nullable();
        });
    }
};