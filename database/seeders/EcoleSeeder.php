<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ecole;

class EcoleSeeder extends Seeder
{
    public function run(): void
    {
        // Génère 20 écoles factices
        Ecole::factory()->count(20)->create();
    }
}
