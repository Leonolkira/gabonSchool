<?php

namespace App\Http\Controllers;

use App\Models\Ecole;
use Illuminate\Http\Request;

class SchoolController extends Controller
{

    public function dashboard()
    {
        $totalEcoles = Ecole::count();
        $ecolesActives = Ecole::where('status', 'active')->count();
        $ecolesInactives = Ecole::where('status', 'inactive')->count();
        $ecolesEnAttente = Ecole::where('status', 'en_attente')->count();

        return view('schoolAdmin.dashboard', compact(
            'totalEcoles',
            'ecolesActives',
            'ecolesInactives',
            'ecolesEnAttente'
        ));
    }
    // Student logique
    public function creates()
    {
        return view('schoolAdmin.studen');
    }
}
