@extends('templates.layout')



@section('content')
<div class="container mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1> ✅ Repair bookings List
            <i class="bi bi-car-front-fill text-primary me-2"></i>
            ({{ $reparations->count() }})
        </h1>
        <a href="{{ route('reparations.create') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-plus-circle me-2"></i>Réserver une Réparation
        </a>
    </div>
    @if(session('success'))
        <div style="color:green">{{ session('success') }}</div>
    @endif

   {{--  <p><a href="{{ route('reparations.create') }}">Create New Repair booking</a></p> --}}

    @if($reparations->isEmpty())
        <p>No reparations found.</p>
    @else
        <table border="2" cellpadding="20" cellspacing="2">
            <thead class="table-dark">
                <tr style="background-color:darkblue">
                    <th>ID</th>
                    <th>Immatriculation</th>
                    <th>Techniciens</th>
                    <th>Date</th>
                    <th>Durée</th>
                    <th>Motifs</th>
                    <th>Coût</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reparations as $reparation)
                    <tr>
                        <td>{{ $reparation->id }}</td>
                        <td>{{ $reparation->vehicle->immatriculation }}</td>
                        <td>{{ $reparation->technicien->nom }} {{ $reparation->technicien->prenom }}</td>
                        <td>{{ optional($reparation->date)->format('Y-m-d') }}</td>
                        <td>{{ optional($reparation->duree_main_oeuvre)->format('H:I:S') }}</td>
                        <td>{{ $reparation->objet_reparation }}</td>
                        <td>{{ $reparation->cout }}</td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('reparations.show', ['reparation' => $reparation,]) }}" class="btn btn-outline-primary" title="Détails">
                                    <i class="bi bi-eye"></i>Show
                                </a>
                                |
                                <a href="{{ route('reparations.edit', $reparation) }}" class="btn btn-outline-warning" title="Modifier">
                                    <i class="bi bi-pencil"></i>Edit
                                </a>
                                |
                                <form action="{{ route('reparations.destroy', $reparation->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Supprimer {{ $reparation->id }} ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Supprimer">
                                        <i class="bi bi-trash">Delete</i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <p><a href="{{ url('/') }}">Back to Home</a></p>
</div>
@endsection