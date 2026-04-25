<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('matricule_utilisateur')->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role_utilisateur', ['CM', 'RS', 'DAG', 'SDM', 'DETENTEUR']);
            $table->enum('etat_utilisateur', ['actif', 'inactif'])->default('actif');
            $table->timestamp('last_conn_utilisateur')->nullable();
            $table->foreignId('service_id')->nullable()->constrained('services');
            $table->foreignId('employe_id')->nullable()->constrained('employes');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
