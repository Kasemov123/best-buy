<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop old string columns
            if (Schema::hasColumn('orders', 'billing_city')) {
                $table->dropColumn(['billing_city', 'billing_state', 'billing_country']);
            }
            if (Schema::hasColumn('orders', 'shipping_city')) {
                $table->dropColumn(['shipping_city', 'shipping_state', 'shipping_country']);
            }
            
            // Add foreign key columns
            $table->unsignedBigInteger('billing_state_id')->nullable();
            $table->unsignedBigInteger('billing_country_id')->nullable();
            $table->unsignedBigInteger('shipping_state_id')->nullable();
            $table->unsignedBigInteger('shipping_country_id')->nullable();
            
            // Add foreign key constraints
            $table->foreign('billing_state_id')->references('id')->on('states');
            $table->foreign('billing_country_id')->references('id')->on('countries');
            $table->foreign('shipping_state_id')->references('id')->on('states');
            $table->foreign('shipping_country_id')->references('id')->on('countries');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['billing_state_id', 'billing_country_id', 'shipping_state_id', 'shipping_country_id']);
            $table->dropColumn(['billing_state_id', 'billing_country_id', 'shipping_state_id', 'shipping_country_id']);
            $table->string('billing_city')->nullable();
            $table->string('billing_state')->nullable();
            $table->string('billing_country')->nullable();
            $table->string('shipping_city')->nullable();
            $table->string('shipping_state')->nullable();
            $table->string('shipping_country')->nullable();
        });
    }
};