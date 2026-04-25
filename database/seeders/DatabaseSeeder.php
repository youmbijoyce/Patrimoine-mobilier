<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use App\Models\Employe;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Services
        $dag    = Service::create(['nom_service' => 'Direction Administrative et Générale', 'nom_direction' => 'DAG']);
        $sdm    = Service::create(['nom_service' => 'Sous-Direction de la Maintenance', 'nom_direction' => 'DAG']);
        $compta = Service::create(['nom_service' => 'Comptabilité Matière', 'nom_direction' => 'DAG']);
        $info   = Service::create(['nom_service' => 'Service Informatique', 'nom_direction' => 'DSI']);
        $rh     = Service::create(['nom_service' => 'Ressources Humaines', 'nom_direction' => 'DRH']);

        // Employés
        $emp1 = Employe::create(['matricule_employe' => 'MAT001', 'nom_empl' => 'MBALLA', 'prenom_empl' => 'Jean', 'nom_poste_emp' => 'Comptable', 'service_id' => $compta->id]);
        $emp2 = Employe::create(['matricule_employe' => 'MAT002', 'nom_empl' => 'BIYA',   'prenom_empl' => 'Marie', 'nom_poste_emp' => 'Chef Service', 'service_id' => $info->id]);
        $emp3 = Employe::create(['matricule_employe' => 'MAT003', 'nom_empl' => 'NKOLO',  'prenom_empl' => 'Paul', 'nom_poste_emp' => 'Technicien', 'service_id' => $sdm->id]);
        $emp4 = Employe::create(['matricule_employe' => 'MAT004', 'nom_empl' => 'FOUDA',  'prenom_empl' => 'Alice', 'nom_poste_emp' => 'Directeur', 'service_id' => $dag->id]);
        $emp5 = Employe::create(['matricule_employe' => 'MAT005', 'nom_empl' => 'ESSONO', 'prenom_empl' => 'Marc', 'nom_poste_emp' => 'Agent', 'service_id' => $rh->id]);

        // Utilisateurs
        User::create([
            'matricule_utilisateur' => 'USR001',
            'name'                  => 'Jean MBALLA',
            'email'                 => 'cm@minepat.cm',
            'password'              => Hash::make('password'),
            'role_utilisateur'      => 'CM',
            'service_id'            => $compta->id,
            'employe_id'            => $emp1->id,
        ]);

        User::create([
            'matricule_utilisateur' => 'USR002',
            'name'                  => 'Marie BIYA',
            'email'                 => 'rs@minepat.cm',
            'password'              => Hash::make('password'),
            'role_utilisateur'      => 'RS',
            'service_id'            => $info->id,
            'employe_id'            => $emp2->id,
        ]);

        User::create([
            'matricule_utilisateur' => 'USR003',
            'name'                  => 'Paul NKOLO',
            'email'                 => 'sdm@minepat.cm',
            'password'              => Hash::make('password'),
            'role_utilisateur'      => 'SDM',
            'service_id'            => $sdm->id,
            'employe_id'            => $emp3->id,
        ]);

        User::create([
            'matricule_utilisateur' => 'USR004',
            'name'                  => 'Alice FOUDA',
            'email'                 => 'dag@minepat.cm',
            'password'              => Hash::make('password'),
            'role_utilisateur'      => 'DAG',
            'service_id'            => $dag->id,
            'employe_id'            => $emp4->id,
        ]);

        User::create([
            'matricule_utilisateur' => 'USR005',
            'name'                  => 'Marc ESSONO',
            'email'                 => 'detenteur@minepat.cm',
            'password'              => Hash::make('password'),
            'role_utilisateur'      => 'DETENTEUR',
            'service_id'            => $rh->id,
            'employe_id'            => $emp5->id,
        ]);
    }
}
