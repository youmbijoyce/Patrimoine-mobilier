<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materiels', function (Blueprint $table) {
            $table->id();
            $table->string('num_inventaire_mat')->unique();
            $table->string('code_mat', 10)->unique();
            $table->string('designation_mat', 35);
            $table->date('date_acq_mat');
            $table->decimal('valeur_acq', 15, 2)->nullable();
            $table->string('ref_fourn_mat')->unique()->nullable();
            $table->string('nom_fourn')->nullable();
            $table->enum('mode_acq', ['don', 'achat', 'dotation']);
            $table->enum('etat_mat', ['fonctionnel', 'défectueux', 'irrécupérable'])->default('fonctionnel');
            $table->enum('statut_mat', ['affecté', 'non affecté', 'en réparation', 'sorti', 'hors service'])->default('non affecté');
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materiels');
    }
};
