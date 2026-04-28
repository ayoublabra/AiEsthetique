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
        Schema::create('menu_photos', function (Blueprint $table) {
            $table->id();
            $table->string('filename');
            $table->string('path');

            // clé étrangère
            $table->unsignedBigInteger('menu_id'); // Foreign key
            $table->foreign('menu_id')->references('id')->on('menus');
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
        Schema::dropIfExists('menu_photos');
    }
};
