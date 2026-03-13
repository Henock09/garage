<?php

namespace App\Http\Controllers;

use App\Models\Technicien;
use Illuminate\Http\Request;

class TechnicienController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $techniciens = Technicien::all();
        return view('techniciens.index', compact('techniciens'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('techniciens.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'specialite' => 'nullable|string|max:255',
            'contact' => 'nullable|string|max:255',
            'statut' => 'nullable|string|max:50',
        ]);

        Technicien::create($request->all());

        return redirect()->route('techniciens.index')
            ->with('success', 'Technicien ajouté avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Technicien $technicien)
    {
        return view('techniciens.show', compact('technicien'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Technicien $technicien)
    {
        return view('techniciens.edit', compact('technicien'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Technicien $technicien)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'specialite' => 'nullable|string|max:255',
            'contact' => 'nullable|string|max:255',
            'statut' => 'nullable|string|max:50',
        ]);

        $technicien->update($request->all());

        return redirect()->route('techniciens.index')
            ->with('success', 'Technicien mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Technicien $technicien)
    {
        $technicien->delete();
        return redirect()->route('techniciens.index')
            ->with('success', 'Technicien supprimé avec succès.');
    }
}
