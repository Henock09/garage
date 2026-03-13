@extends('templates.layout')


@section('content')
    <h1>Repair Booking Details 🔍</h1>

    <p><strong>ID:</strong> {{ $reparation->id }}</p>
    <p><strong>Immatricule:</strong> {{ $reparation->vehicle->immatricule }}</p>
    <p><strong>Technicien:</strong> {{ $reparation->technicien->nom }} {{ $reparation->technicien->prenom }}</p>
    <p><strong>Date:</strong> {{ optional($reparation->date)->format('Y-m-d') }}</p>
    <p><strong>Durée:</strong> {{ optional($reparation->duree_main_oeuvre)->format('H:I:S') }}</p>
    <p><strong>Motif:</strong> {{ $reparation->objet_reparation }}</p>
    <p><strong>Coût:</strong> {{ $reparation->cout }}</p>
    <p>
        <a href="{{ route('reparations.edit', $reparation->id) }}">Edit</a>
        |
        <a href="{{ route('reparations.index') }}">Back to Repair bookings List</a>
    </p>
@endsection
