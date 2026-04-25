<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
            $table->string('code_demande')->unique();
            $table->string('motif_demande');
            $table->text('contenu_demande'); // JSON liste matériels requis
            $table->enum('etat_demande', [
                'EN_COURS_RS',
                'EN_COURS_CM',
                'EN_COURS_DAG',
                'APPROUVEE',
                'REJETEE'
            ])->default('EN_COURS_RS');
            $table->date('date_demande');
            $table->foreignId('demandeur_id')->constrained('users'); // Détenteur / RS
            $table->foreignId('service_id')->constrained('services');
            $table->string('num_bsp')->nullable(); // Généré après approbation DAG
            $table->timestamp('validated_rs_at')->nullable();
            $table->timestamp('validated_cm_at')->nullable();
            $table->timestamp('validated_dag_at')->nullable();
            $table->text('motif_rejet')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes');
    }
};
