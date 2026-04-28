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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('nom_menu');
            $table->text('description')->nullable();
            $table->decimal('prix', 10, 2);
            $table->integer('duree'); // durée en minutes par exemple
            $table->unsignedBigInteger('prestation_id');

            // clé étrangère
            $table->foreign('prestation_id')
                  ->references('id')
                  ->on('prestations')
                  ->onDelete('cascade');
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
        Schema::dropIfExists('menus');
    }
};
