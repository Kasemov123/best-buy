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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('type'); // 'order_placed', 'order_status_changed', etc.
            $table->text('message');
            $table->text('data')->nullable(); // JSON data
            $table->string('link')->nullable(); // URL to redirect when clicked
            $table->boolean('is_read')->default(false);
            $table->boolean('is_admin')->default(false); // Whether this is for admin
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};