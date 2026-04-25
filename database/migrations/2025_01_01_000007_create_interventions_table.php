<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interventions', function (Blueprint $table) {
            $table->id();
            $table->string('code_intervention')->unique();
            $table->foreignId('materiel_id')->constrained('materiels')->onDelete('cascade');
            $table->string('motif_intervention');
            $table->string('nom_intervenant');
            $table->date('date_intervention');
            $table->text('resultat_intervention')->nullable();
            $table->enum('etat_intervention', ['en cours', 'terminé'])->default('en cours');
            $table->enum('type_intervention', ['maintenance', 'réparation', 'remplacement']);
            $table->foreignId('user_id')->constrained('users'); // SDM qui enregistre
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interventions');
    }
};
