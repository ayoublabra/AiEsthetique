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
        Schema::create('shops', function (Blueprint $table) {
            $table->id();
            $table->string('nom_salon');
            $table->string('description');
            $table->string('site_web')->nullabell();
            $table->string('email')->unique();
            $table->string('ice')->unique();
            $table->string('telephone');
            $table->string('adresse');
            $table->enum('gender', ['MALE', 'FEMALE', 'MIXTE']);
            $table->boolean('is_abonnement_active')->nullable()->default(false);

            $table->unsignedBigInteger('user_id'); // Foreign key
            $table->foreign('user_id')->references('id')->on('users');
            $table->unsignedBigInteger('pays_id'); // Foreign key
            $table->foreign('pays_id')->references('id')->on('pays');
            $table->unsignedBigInteger('region_id'); // Foreign key
            $table->foreign('region_id')->references('id')->on('regions');
            $table->unsignedBigInteger('ville_id'); // Foreign key
            $table->foreign('ville_id')->references('id')->on('villes');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shops');
    }
};
