@extends('templates.layout')

@section('title', 'Liste des Techniciens')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="bi bi-car-front-fill text-primary me-2"></i>
            Techniciens ({{ $techniciens->count() }})
        </h2>
        <a href="{{ route('techniciens.create') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-plus-circle me-2"></i>Nouveau Technicien
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($techniciens->count() > 0)
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Nom</th>
                            <th>Spécialité</th>
                            <th>Contact</th>
                            <th>Statut</th>
                            <th>Réparations</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($techniciens as $technicien)
                            <tr>
                                <td><strong>{{ $technicien->nom }} {{ $technicien->prenom }}</strong></td>
                                <td>
                                    @switch($technicien->specialite)
                                        @case('Technicien en diagnostic') <span class="badge bg-info">Technicien en diagnostic</span> @break
                                        @case('Technicien en maintenance') <span class="badge bg-warning">Technicien en maintenance</span> @break
                                        @case('Technicien en carrosserie') <span class="badge bg-primary">Technicien en carrosserie</span> @break
                                        @case('Technicien en peinture') <span class="badge bg-success">Technicien en peinture</span> @break
                                        @case('Technicien en esthétique') <span class="badge bg-info">Technicien en esthétique</span> @break
                                        @default <span class="badge bg-secondary">N/C</span>
                                    @endswitch
                                </td>
                                <td>{{ $technicien->contact ?? '-' }}</td>
                                <td>
                                    @switch($technicien->statut)
                                        @case('apprentice') <span class="badge bg-info">Apprentice</span> @break
                                        @case('junior') <span class="badge bg-warning">Junior</span> @break
                                        @case('senior') <span class="badge bg-primary">Senior</span> @break
                                        @case('expert') <span class="badge bg-success">Expert</span> @break
                                        @default <span class="badge bg-secondary">N/C</span>
                                    @endswitch
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark">
                                        {{ $technicien->reparations->count() }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('techniciens.show', $technicien) }}" class="btn btn-outline-primary">
                                            <i class="bi bi-eye">Show</i>
                                        </a>
                                        <a href="{{ route('techniciens.edit', $technicien->id) }}" class="btn btn-outline-warning">
                                            <i class="bi bi-pencil">Edit</i>
                                        </a>
                                        <form method="POST" action="{{ route('techniciens.destroy', $technicien) }}" class="d-inline"
                                              onsubmit="return confirm('Supprimer {{ $technicien->nom }} ?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-outline-danger" type="submit">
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
            <div class="card-footer">
                Total : {{ $techniciens->count() }} techniciens
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-person-lines-fill display-1 text-muted mb-3"></i>
            <h4>Aucun technicien</h4>
            <a href="{{ route('techniciens.create') }}" class="btn btn-success">Ajouter le premier</a>
        </div>
    @endif
</div>
@endsection
