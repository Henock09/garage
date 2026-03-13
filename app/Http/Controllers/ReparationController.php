<?php

namespace App\Http\Controllers;

use App\Models\Reparation;
use App\Models\Technicien;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReparationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //  $reparations = Auth::user()->reparations;

        $reparations = Reparation::with(['vehicle', 'technicien'])->paginate(10);
        return view('reparations.index', compact('reparations'));

        // return view('reparations.index', compact('reparations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $vehicles = Vehicle::all();
        $techniciens = Technicien::all();
        return view('reparations.create', compact('vehicles', 'techniciens'));
        // return view('reparations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $user = Auth::user();
        $data = $request->validate([
            'vehicles_id' => 'required|exists:vehicles,id',
            'techniciens_id' => 'nullable|exists:techniciens,id',
            'date' => 'required|date',
            'duree_main_oeuvre' => 'nullable|date_format:H:i',
            'objet_reparation' => 'required|string|max:500',
            'cout' => 'required|numeric|min:0',
        ]);

        $user->reparations()->create($data);

        return redirect()->route('reparations.index')->with('success', 'Repair booking created successfully.');
    }
    /**
     * Display the specified resource.
     */
    public function show(Reparation $reparation)
    {
        return view('reparations.show', compact('reparation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reparation $reparation)
    {
        $vehicles = Vehicle::all();
        $techniciens = Technicien::all();
        return view('reparations.edit', compact('reparation', 'vehicles', 'techniciens'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reparation $reparation)
    {
        $data = $request->validate([
            'vehicles_id' => 'required|exists:vehicles,id',
            'techniciens_id' => 'nullable|exists:techniciens,id',
            'date' => 'required|date',
            'duree_main_oeuvre' => 'nullable|date_format:H:i',
            'objet_reparation' => 'required|string|max:500',
            'cout' => 'required|numeric|min:0',
        ]);

        $reparation->update($data);

        return redirect()->route('reparations.index')->with('success', 'Repair booking updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reparation $reparation)
    {
        $reparation->delete();

        return redirect()->route('reparations.index')->with('success', 'Repair booking deleted successfully.');
    }
}
