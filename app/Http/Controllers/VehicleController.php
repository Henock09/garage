<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $vehicles = Auth::user()->vehicles()->with(['user', 'reparations'])->paginate(10);
         $vehicles = Vehicle::with(['user', 'reparations'])->paginate(10);
        return view('vehicles.index', compact('vehicles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $vehicles = Auth::user()->vehicles()->with(['user', 'reparations'])->paginate(10);
        $vehicles = Vehicle::with(['user', 'reparations'])->paginate(10);
        $users = User::select('id', 'name', 'email')->get();
        return view('vehicles.create', compact('users', 'vehicles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'users_id' => 'required|exists:users,id',
            'immatriculation' => 'required|string|max:20|unique:vehicles,immatriculation',
            'marque' => 'required|string|max:50',
            'modele' => 'required|string|max:50',
            'couleur' => 'nullable|string|max:30',
            'annee' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'kilometrage' => 'nullable|integer|min:0',
            'carosserie' => 'nullable|string|max:30',
            'energie' => 'nullable|string|max:20',
            'boite' => 'nullable|string|max:20',
        ]);

        Vehicle::create($validated);

        return redirect()->route('vehicles.index')->with('success', 'Véhicule ajouté !');
    }

    /**
     * Display the specified resource.
     */
    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['user', 'reparations.technicien']);
        return view('vehicles.show', compact('vehicle'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vehicle $vehicle)
    {
        $users = User::select('id', 'name', 'email')->get();
        return view('vehicles.edit', compact('vehicle', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'users_id' => 'required|exists:users,id',
            'immatriculation' => 'required|string|max:20|unique:vehicles,immatriculation,' . $vehicle->id,
            'marque' => 'required|string|max:50',
            'modele' => 'required|string|max:50',
            'couleur' => 'nullable|string|max:30',
            'annee' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'kilometrage' => 'nullable|integer|min:0',
            'carosserie' => 'nullable|string|max:30',
            'energie' => 'nullable|string|max:20',
            'boite' => 'nullable|string|max:20',
        ]);

        $vehicle->update($validated);

        return redirect()->route('vehicles.index')->with('success', 'Véhicule mis à jour !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();  // Cascade delete réparations via migration
        return redirect()->route('vehicles.index')->with('success', 'Véhicule supprimé !');
    }
}
