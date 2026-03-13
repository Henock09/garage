@extends('templates.layout')

@section('title', 'Vehicle - ' . $vehicle->immatriculation)

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg">
                <div class="card-header bg-gradient text-white position-relative overflow-hidden">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="mb-0">
                                <i class="bi bi-car-front-fill me-3"></i>
                                {{ $vehicle->immatriculation }}
                            </h2>
                            <p class="mb-0 mt-1 opacity-75">{{ $vehicle->marque }} {{ $vehicle->modele }}</p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <span class="badge bg-success fs-6 me-2">{{ $vehicle->energie ?? 'N/C' }}</span>
                            <span class="badge bg-info fs-6">{{ $vehicle->boite ?? 'N/C' }}</span>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    {{-- Infos principales --}}
                    <div class="row mb-5">
                        <div class="col-md-6">
                            <h5><i class="bi bi-person-circle text-primary me-2"></i>Propriétaire</h5>
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title mb-1">{{ $vehicle->user->name ?? 'Non assigné' }}</h6>
                                    @if($vehicle->user->email)
                                        <p class="mb-1 text-muted">{{ $vehicle->user->email }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5><i class="bi bi-gear-wide-connected text-primary me-2"></i>Caractéristiques</h5>
                            <ul class="list-unstyled">
                                <li><strong>Année :</strong> {{ $vehicle->annee ?? '-' }}</li>
                                <li><strong>Km :</strong> {{ $vehicle->kilometrage ? number_format($vehicle->kilometrage) . ' km' : '-' }}</li>
                                <li><strong>Carrosserie :</strong> {{ $vehicle->carosserie ?? '-' }}</li>
                                <li><strong>Couleur :</strong> {{ $vehicle->couleur ?? '-' }}</li>
                            </ul>
                        </div>
                    </div>

                    {{-- Historique réparations --}}
                    <h5 class="mb-3">
                        <i class="bi bi-tools text-warning me-2"></i>
                        Historique des réparations ({{ $vehicle->reparations->count() }})
                    </h5>
                    @if($vehicle->reparations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Technicien</th>
                                        <th>Objet</th>
                                        <th>Coût</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($vehicle->reparations as $reparation)
                                        <tr>
                                            <td>{{ $reparation->date->format('d/m/Y') }}</td>
                                            <td>{{ $reparation->technicien->nom ?? 'N/C' }}</td>
                                            <td>{{ Str::limit($reparation->objet_reparation, 50) }}</td>
                                            <td><strong>{{ number_format($reparation->cout, 2) }} €</strong></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            Aucune réparation enregistrée pour ce véhicule
                        </div>
                    @endif
                </div>

                <div class="card-footer bg-transparent border-0 pt-0">
                    <div class="d-flex gap-2">
                        <a href="{{ route('reparations.create') }}?vehicles_id={{ $vehicle->id }}" class="btn btn-success">
                            <i class="bi bi-plus-circle me-2"></i>Nouvelle réparation
                        </a>
                        <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-warning">Modifier</a>
                        <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Retour à la liste</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
