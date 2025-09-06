<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SchoolClass; // Assure-toi que ton modèle existe bien

class SchoolClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = [
    [
        'school_id'   => 1,
        'name'        => '6ème A',
        'code'        => 1001,
    ],
    [
        'school_id'   => 1,
        'name'        => '6ème B',
        'code'        => 1002,
    ],
    [
        'school_id'   => 1,
        'name'        => 'Terminale S',
        'code'        => 2001,
    ],
    [
        'school_id'   => 1,
        'name'        => 'Terminale L',
        'code'        => 2002,
    ],
];

foreach ($classes as $class) {
    SchoolClass::create($class);
}

    }
}
