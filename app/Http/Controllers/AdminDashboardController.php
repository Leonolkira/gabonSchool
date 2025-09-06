<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ecole;
use App\Http\Requests\EcoleRequest;

class AdminDashboardController extends Controller
{
    /**
     * Affiche le dashboard principal
     */
    public function dashboard()
    {
        $totalEcoles = Ecole::count();
        $ecolesActives = Ecole::where('status', 'active')->count();
        $ecolesInactives = Ecole::where('status', 'inactive')->count();
        $ecolesEnAttente = Ecole::where('status', 'en_attente')->count();

        return view('superAdmin.dashboard', compact(
            'totalEcoles',
            'ecolesActives',
            'ecolesInactives',
            'ecolesEnAttente'
        ));
    }

    /**
     * Affiche la liste des écoles avec recherche et filtrage
     */
    public function lists(Request $request)
    {
        $query = Ecole::query();

        if ($request->filled('nom_ecole')) {
            $query->where('nom_ecole', 'like', '%' . $request->nom_ecole . '%');
        }

        if ($request->filled('nom_principal')) {
            $query->where('nom_principal', 'like', '%' . $request->nom_principal . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $direction = $request->get('direction', 'asc');
        if (!in_array($direction, ['asc', 'desc'])) {
            $direction = 'asc';
        }

        $ecoles = $query->orderBy('nom_ecole', $direction)->paginate(10);
        $ecoles->appends($request->query());

        return view('superAdmin.dashboard.lists', compact('ecoles', 'direction'));
    }

    /**
     * Affiche le formulaire de création d'une école
     */
    public function create()
    {
        return view('superAdmin.dashboard.create');
    }

    /**
     * Enregistre une nouvelle école avec gestion de la photo
     */
    public function store(EcoleRequest $request)
    {
        try {
            $data = $request->validated();

            // Upload photo si présente
            if ($request->hasFile('photo')) {
                $fileName = time() . '_' . $request->photo->getClientOriginalName();
                $path = $request->photo->storeAs('photos_ecoles', $fileName, 'public');
                $data['photo'] = $path;
            }

            $data['user_id'] = auth()->id();

            $ecole = Ecole::create($data);

            return redirect()
                ->route('dashbaord.list')
                ->with('success', 'L\'école "' . $ecole->nom_ecole . '" a été créée avec succès.');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Une erreur est survenue lors de la création de l\'école. Veuillez réessayer.');
        }
    }

    /**
     * Affiche une école spécifique
     */
    public function show(Ecole $ecole)
    {
        return view('superAdmin.dashboard.show', compact('ecole'));
    }

    /**
     * Affiche le formulaire d'édition d'une école
     */
    public function edit($id)
    {
        $ecole = Ecole::findOrFail($id);
        return view('superAdmin.dashboard.edit', compact('ecole'));
    }
    /**
     * Met à jour une école avec gestion de la photo
     */
    public function update(Request $request, $id)
    {
        $ecole = Ecole::findOrFail($id);

        try {
            $rules = [
                'nom_ecole' => 'required|string|max:255|unique:ecoles,nom_ecole,' . $ecole->id,
                'email_ecole' => 'required|email|max:255|unique:ecoles,email_ecole,' . $ecole->id,
                'nom_principal' => 'required|string|max:255',
                'telephone' => 'required|string|max:20',
                'adresse' => 'required|string|max:255',
                'code_postal' => 'required|string|max:10',
                'ville' => 'required|string|max:100',
                'type_ecole' => 'required|string',
                'status' => 'required|string',
                'confirmation' => 'required|accepted',
                'photo' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            ];

            $validatedData = $request->validate($rules);

            // Upload photo si présente
            if ($request->hasFile('photo')) {
                $fileName = time() . '_' . $request->photo->getClientOriginalName();
                $path = $request->photo->storeAs('photos_ecoles', $fileName, 'public');
                $validatedData['photo'] = $path;
            }

            $ecole->update($validatedData);

            return redirect()->route('dashbaord.list')
                ->with('success', 'L\'école "' . $ecole->nom_ecole . '" a été mise à jour avec succès.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Une erreur est survenue lors de la mise à jour.');
        }
    }

    /**
     * Met à jour le status d'une école
     */
    public function updateStatus(Request $request, Ecole $ecole)
    {
        $request->validate([
            'status' => 'required|in:active,inactive,en_attente,suspendue'
        ]);

        try {
            $ecole->update(['status' => $request->status]);

            return redirect()
                ->back()
                ->with('success', 'Le status de l\'école "' . $ecole->nom_ecole . '" a été mis à jour avec succès.');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Une erreur est survenue lors de la mise à jour du status.');
        }
    }

    /**
     * Supprime une école (soft delete)
     */
    public function destroy($id)
    {
        $user = auth()->user();
        if ($user->role !== 'Super_admin') {
            abort(403, 'Accès refusé');
        }

        try {
            $ecole = Ecole::findOrFail($id);
            $nomEcole = $ecole->nom_ecole;
            $ecole->delete();

            return redirect()
                ->route('dashbaord.list')
                ->with('success', 'L\'école "' . $nomEcole . '" a été supprimée avec succès.');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }
}
