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
        Schema::create('rendezvous', function (Blueprint $table) {
            $table->id();
              // client (user avec role Client)
            $table->unsignedBigInteger('client_id'); // Foreign key
            $table->foreign('client_id')->references('id')->on('users');
            // prestataire (particulier ou collaborateur)
            $table->unsignedBigInteger('prestataire_id'); // Foreign key
            $table->foreign('prestataire_id')->references('id')->on('users');
            // menu choisi
            $table->unsignedBigInteger('menu_id'); // Foreign key
            $table->foreign('menu_id')->references('id')->on('menus');
            // date et heure
            $table->date('date');
            $table->time('heure');
            // statut
            $table->enum('statut', ['en_attente', 'confirme', 'annule'])->default('en_attente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rendezvous');
    }
};
