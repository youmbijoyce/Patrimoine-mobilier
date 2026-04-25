<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employes', function (Blueprint $table) {
            $table->id();
            $table->string('matricule_employe')->unique();
            $table->string('nom_empl');
            $table->string('prenom_empl');
            $table->string('nom_poste_emp')->nullable();
            $table->string('code_poste')->unique()->nullable();
            $table->date('prise_service_emp')->nullable();
            $table->string('sup_hierarchique')->nullable();
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employes');
    }
};
