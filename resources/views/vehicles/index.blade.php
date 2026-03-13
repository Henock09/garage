@extends('templates.layout')

@section('title', 'Vehicles list')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="bi bi-car-front-fill text-primary me-2"></i>
            Véhicules ({{ $vehicles->total() }})
        </h2>
        <a href="{{ route('vehicles.create') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-plus-circle me-2"></i>Nouveau véhicule
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($vehicles->count() > 0)
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Immatriculation</th>
                            <th>Marque / Modèle</th>
                            <th>Propriétaire</th>
                            <th>Année</th>
                            <th>Km</th>
                            <th>Réparations</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vehicles as $vehicle)
                            <tr>
                                <td>
                                    <strong class="text-primary">{{ $vehicle->immatriculation }}</strong>
                                    @if($vehicle->energie)
                                        <span class="badge bg-secondary ms-1">{{ $vehicle->energie }}</span>
                                    @endif
                                </td>
                                <td>{{ $vehicle->marque }} {{ $vehicle->modele }}</td>
                                <td>
                                    <span class="fw-bold">{{ $vehicle->user->name ?? 'N/C' }}</span>
                                    @if($vehicle->user->email)
                                        <br><small class="text-muted">{{ $vehicle->user->email }}</small>
                                    @endif
                                </td>
                                <td>{{ $vehicle->annee ?? '-' }}</td>
                                <td>{{ $vehicle->kilometrage ? number_format($vehicle->kilometrage, 0) . ' km' : '-' }}</td>
                                <td>
                                    <span class="badge {{ $vehicle->reparations->count() > 0 ? 'bg-warning' : 'bg-secondary' }}">
                                        {{ $vehicle->reparations->count() }} réparation(s)
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-outline-primary" title="Détails">
                                            <i class="bi bi-eye">Show</i>
                                        </a>
                                        <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-outline-warning" title="Modifier">
                                            <i class="bi bi-pencil">Edit</i>
                                        </a>
                                        <form method="POST" action="{{ route('vehicles.destroy', $vehicle) }}" class="d-inline" 
                                              onsubmit="return confirm('Supprimer {{ $vehicle->immatriculation }} ?')">
                                            @csrf @method('DELETE')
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
            </div>
            <div class="card-footer bg-light border-0 py-3">
                {{ $vehicles->links() }}
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-car-front display-1 text-muted mb-4"></i>
            <h4 class="text-muted">Aucun véhicule enregistré</h4>
            <p class="text-muted">Commencez par <a href="{{ route('vehicles.create') }}" class="text-decoration-none">ajouter le premier</a></p>
        </div>
    @endif
</div>
@endsection
