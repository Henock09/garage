@extends('templates.layout')



@section('content')

    <h1> ✅ Repair bookings List</h1>

    @if(session('success'))
        <div style="color:green">{{ session('success') }}</div>
    @endif

    <p><a href="{{ route('reparations.create') }}">Create New Repair booking</a></p>

    @if($reparations->isEmpty())
        <p>No reparations found.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Immatricule</th>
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
                        <td>{{ $reparation->vehicle->immatricule }}</td>
                        <td>{{ $reparation->technicien->nom }} {{ $reparation->technicien->prenom }}</td>
                        <td>{{ optional($reparation->date)->format('Y-m-d') }}</td>
                        <td>{{ optional($reparation->duree_main_oeuvre)->format('H:I:S') }}</td>
                        <td>{{ $reparation->objet_reparation }}</td>
                        <td>{{ $reparation->cout }}</td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('reparations.show', $reparation) }}" class="btn btn-outline-primary" title="Détails">
                                    <i class="bi bi-eye">Show</i>
                                </a>
                                |
                                <a href="{{ route('reparations.edit', $reparation->id) }}" class="btn btn-outline-warning" title="Modifier">
                                    <i class="bi bi-pencil">Edit</i>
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

@endsection