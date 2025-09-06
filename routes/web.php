<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\Administration\StudentController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Requests\EcoleRequest;
use Illuminate\Support\Facades\Route;



// Redirection de la page d'accueil vers login
Route::get('/', function () {
    return redirect()->route('login');
})->name('accueil');
/*
|--------------------------------------------------------------------------
| Routes d'Authentification
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showFormLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showSignUp'])->name('register');
    Route::post('/register', [AuthController::class, 'signUp'])->name('register.submit');
});

// Déconnexion (accessible seulement si connecté)
Route::middleware('auth')->post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Dashboard Générique (Redirection automatique selon rôle)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->get('/dashboard', function () {
    return redirect()->route(match (auth()->user()->role) {
        'Super_admin' => 'admin.dashboard',
        'school_admin' => 'schooladmin.dashboard',
        'teacher' => 'teacher.dashboard',
        'student' => 'student.dashboard',
        'parent' => 'parent.dashboard',
        default => 'profile'
    });
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| Routes Super Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Super_admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboards
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/preskool-dashboard', [DashboardController::class, 'preskoolDashboard'])->name('preskool.dashboard');
    Route::get('/dashboard/list', [DashboardController::class, 'list'])->name('dashboard.list');

    // Profil Super Admin
    Route::get('/profile', function () {
        return view('superAdmin.profileA');
    })->name('profile');

    // CRUD Écoles
    Route::get('/create', [AdminDashboardController::class, 'create'])->name('create');
    Route::post('/store', [AdminDashboardController::class, 'store'])->name('store');

    // Routes avec paramètre école
    Route::prefix('{ecole}')->group(function () {
        Route::get('/show', [AdminDashboardController::class, 'show'])->name('show');
        Route::get('/edit', [AdminDashboardController::class, 'edit'])->name('edit');
        Route::put('/', [AdminDashboardController::class, 'update'])->name('update');
        Route::delete('/', [AdminDashboardController::class, 'destroy'])->name('destroy');
        Route::patch('/status', [AdminDashboardController::class, 'updateStatus'])->name('updateStatus');
    });
});

// Route de liste compatible avec l'ancienne structure
Route::middleware(['auth', 'role:Super_admin'])->get('/dashboard/list', [AdminDashboardController::class, 'lists'])->name('dashbaord.list');

/*
|--------------------------------------------------------------------------
| Routes School Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:school_admin'])->prefix('schooladmin')->name('schooladmin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('schoolAdmin.dashboard');
    })->name('dashboard');

    Route::get('/profile', function () {
        return view('layouts.nav.profile');
    })->name('profile');
});

/*
|--------------------------------------------------------------------------
| Routes Teacher (Enseignant)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', function () {
        return view('teacher.dashboard');
    })->name('dashboard');

    Route::get('/profile', function () {
        return view('layouts.nav.profile');
    })->name('profile');
});

/*
|--------------------------------------------------------------------------
| Routes Student (Étudiant)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', function () {
        return view('student.dashboard');
    })->name('dashboard');

    Route::get('/profile', function () {
        return view('layouts.nav.profile');
    })->name('profile');
});

/*
|--------------------------------------------------------------------------
| Routes Parent
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:parent'])->prefix('parent')->name('parent.')->group(function () {
    Route::get('/dashboard', function () {
        return view('parent.dashboard');
    })->name('dashboard');

    Route::get('/profile', function () {
        return view('layouts.nav.profile');
    })->name('profile');
});

/*
|--------------------------------------------------------------------------
| Routes Profil Génériques (Fallback)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', function () {
        return match (auth()->user()->role) {
            'Super_admin' => view('superAdmin.profileA'),
            default => view('layouts.nav.profile')
        };
    })->name('profile');

    // Alias pour compatibilité
    Route::get('/profil', function () {
        return redirect()->route('profile');
    })->name('profil');
});

/*
|--------------------------------------------------------------------------
| Routes School Admin - Gestion Étudiants
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:school_admin'])->prefix('schooladmin')->name('schooladmin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('schoolAdmin.dashboard');
    })->name('dashboard');

    // Gestion des étudiants
    Route::prefix('students')->name('students.')->group(function () {
        Route::get('/', [StudentController::class, 'index'])->name('index');
        Route::get('/list', [StudentController::class, 'index'])->name('list'); // Gardé pour compatibilité
        Route::get('/create', [StudentController::class, 'create'])->name('create');
        Route::post('/', [StudentController::class, 'store'])->name('store');
        Route::get('/{student}', [StudentController::class, 'show'])->name('show');
        Route::get('/{student}/edit', [StudentController::class, 'edit'])->name('edit');
        Route::put('/{student}', [StudentController::class, 'update'])->name('update');
        Route::delete('/{student}', [StudentController::class, 'destroy'])->name('destroy');
        Route::patch('/{student}/toggle-status', [StudentController::class, 'toggleStatus'])->name('toggle-status');
    });

    // API pour les classes par école
    Route::get('/api/classes-by-school', [StudentController::class, 'getClassesBySchool'])->name('api.classes-by-school');

    Route::get('/profile', function () {
        return view('layouts.nav.profile');
    })->name('profile');
});

// Routes de compatibilité (à supprimer après migration)
Route::middleware(['auth', 'role:school_admin'])->group(function () {
    Route::redirect('/schoolAdmin/liste', '/schooladmin/students');
    Route::redirect('/schoolAdmin/crée', '/schooladmin/students/create');
    Route::redirect('/schoolAdmin/modification', '/schooladmin/students/edit');
    Route::redirect('/schoolAdmin/information', '/schooladmin/students/show');
});
