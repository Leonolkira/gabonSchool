<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentRequest;
use App\Models\Student;
use App\Models\Ecole;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with(['ecole', 'class']);

        // Filtrer par école si l'utilisateur est school_admin
        if (Auth::user()->role === 'school_admin') {
            $query->where('ecole_id', Auth::user()->school_id);
        }

        // Recherche
        if ($request->filled('search_number')) {
            $query->where('numero_etudiant', 'like', '%' . $request->search_number . '%');
        }

        if ($request->filled('search_name')) {
            $query->search($request->search_name);
        }

        $students = $query->paginate(15);

        // CORRECTION: Retourner la vue de liste des étudiants
        return view('schoolAdmin.students.index', compact('students'));
    }

    public function create()
    {
        $schools = $this->getAvailableSchools();
        $classes = $this->getAvailableClasses();

        return view('schoolAdmin.students.create', compact('schools', 'classes'));
    }

    public function store(StudentRequest $request)
    {
        $data = $request->validated();

        // Générer le numéro étudiant
        $data['numero_etudiant'] = $this->generateStudentNumber();

        // Gérer l'upload de photo
        if ($request->hasFile('photo')) {
            $data['photo'] = $this->uploadPhoto($request->file('photo'));
        }

        // Créer l'étudiant
        Student::create($data);

        return redirect()
            ->route('schooladmin.students.list') // CORRECTION: Utiliser le bon nom de route
            ->with('success', 'Étudiant créé avec succès.');
    }

    public function show(Student $student)
    {
        $this->authorizeStudentAccess($student);

        $student->load(['ecole', 'class']);

        return view('schoolAdmin.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $this->authorizeStudentAccess($student);

        $schools = $this->getAvailableSchools();
        $classes = $this->getAvailableClasses($student->ecole_id);

        return view('schoolAdmin.students.edit', compact('student', 'schools', 'classes'));
    }

    public function update(StudentRequest $request, Student $student)
    {
        $this->authorizeStudentAccess($student);

        $data = $request->validated();

        // Gérer l'upload de photo
        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo
            if ($student->photo) {
                Storage::delete('public/students/' . $student->photo);
            }
            $data['photo'] = $this->uploadPhoto($request->file('photo'));
        }

        $student->update($data);

        return redirect()
            ->route('schooladmin.students.show', $student)
            ->with('success', 'Étudiant mis à jour avec succès.');
    }

    public function destroy(Student $student)
    {
        $this->authorizeStudentAccess($student);

        // Supprimer la photo si elle existe
        if ($student->photo) {
            Storage::delete('public/students/' . $student->photo);
        }

        $student->delete();

        return redirect()
            ->route('schooladmin.students.list') // CORRECTION: Utiliser le bon nom de route
            ->with('success', 'Étudiant supprimé avec succès.');
    }

    public function toggleStatus(Student $student)
    {
        $this->authorizeStudentAccess($student);

        $student->update(['is_active' => !$student->is_active]);

        $status = $student->is_active ? 'activé' : 'désactivé';

        return response()->json([
            'success' => true,
            'message' => "Étudiant {$status} avec succès.",
            'is_active' => $student->is_active
        ]);
    }

    public function getClassesBySchool(Request $request)
    {
        $classes = SchoolClass::where('ecole_id', $request->school_id)
            ->where('is_active', true)
            ->get(['id', 'name']);

        return response()->json($classes);
    }

    // Méthodes privées
    private function getAvailableSchools()
    {
        if (Auth::user()->role === 'school_admin') {
            return Ecole::where('id', Auth::user()->school_id)->get();
        }

        return Ecole::where('status', 'active')->get();
    }

    private function getAvailableClasses($ecoleId = null)
    {
        $query = SchoolClass::where('is_active', true);

        if (Auth::user()->role === 'school_admin') {
            $query->where('ecole_id', Auth::user()->school_id);
        } elseif ($ecoleId) {
            $query->where('ecole_id', $ecoleId);
        }

        return $query->get();
    }

    private function uploadPhoto($file)
    {
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->storeAs('public/students', $filename);
        return $filename;
    }

    private function authorizeStudentAccess(Student $student)
    {
        if (Auth::user()->role === 'school_admin' && $student->ecole_id !== Auth::user()->ecole_id) { // Changé school_id en ecole_id
            abort(403, 'Accès non autorisé à cet étudiant.');
        }
    }

    private function generateStudentNumber()
    {
        $year = date('Y');
        $lastStudent = Student::whereYear('created_at', $year)->latest('id')->first();
        $nextNumber = $lastStudent ? intval(substr($lastStudent->numero_etudiant, -3)) + 1 : 1;

        return 'ETU' . $year . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }
}