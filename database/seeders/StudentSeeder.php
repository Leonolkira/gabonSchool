<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Ecole;
use App\Models\SchoolClass;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run()
    {
        // Assurez-vous d'avoir au moins une école et une classe
        $ecole = Ecole::first();
        $class = SchoolClass::first();
        
        if (!$ecole || !$class) {
            $this->command->info('Créez d\'abord une école et une classe avant de créer des étudiants');
            return;
        }

        Student::create([
            'first_name' => 'Jean',
            'last_name' => 'Dupont',
            'email' => 'jean.dupont@example.com',
            'phone' => '0123456789',
            'gender' => 'Masculin',
            'birth_date' => '2005-03-15',
            'school_id' => $ecole->id,
            'class_id' => $class->id,
            'father_name' => 'Pierre Dupont',
            'father_phone' => '0123456788',
            'mother_name' => 'Marie Dupont',
            'mother_phone' => '0123456787',
            'address' => '123 Rue de la République, 75001 Paris',
        ]);

        Student::create([
            'first_name' => 'Sophie',
            'last_name' => 'Martin',
            'email' => 'sophie.martin@example.com',
            'phone' => '0123456790',
            'gender' => 'Féminin',
            'birth_date' => '2006-07-22',
            'school_id' => $ecole->id,
            'class_id' => $class->id,
            'father_name' => 'Paul Martin',
            'father_phone' => '0123456791',
            'mother_name' => 'Julie Martin',
            'mother_phone' => '0123456792',
            'address' => '456 Avenue des Champs, 75008 Paris',
        ]);
    }
}