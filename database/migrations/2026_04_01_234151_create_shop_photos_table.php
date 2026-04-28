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
        Schema::create('shop_photos', function (Blueprint $table) {
            $table->id();
            $table->string('filename');
            $table->string('path');
            $table->boolean('is_profile')->nullable()->default(false);
            $table->unsignedBigInteger('shop_id'); // Foreign key
            $table->foreign('shop_id')->references('id')->on('shops');
            $table->unsignedBigInteger('user_id'); // Foreign key
            $table->foreign('user_id')->references('id')->on('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_photos');
    }
};
