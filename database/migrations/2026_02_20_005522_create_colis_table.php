<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('colis', function (Blueprint $table) {
            $table->id();
            $table->string('numero_suivi')->unique();
            $table->string('expediteur');
            $table->string('destinataire');
            $table->string('telephone');
            $table->text('adresse_depart');
            $table->text('adresse_arrivee');
            $table->string('statut')->default('Enregistré');
            $table->timestamp('date_envoi')->nullable();
            $table->timestamp('date_livraison')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('colis');
    }
};