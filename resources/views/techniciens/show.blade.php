@extends('templates.layout')

@section('title', $technicien->nom)

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3>{{ $technicien->nom }} {{ $technicien->prenom }}</h3>
                            <span class="badge fs-6 bg-success">{{ ucfirst($technicien->statut) }}</span>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('techniciens.edit', $technicien->id) }}" class="btn btn-outline-light">Modifier</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <h6><i class="bi bi-briefcase me-2 text-primary"></i>Spécialité</h6>
                            <p class="lead">{{ $technicien->specialite ?? 'Non spécifiée' }}</p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <h6><i class="bi bi-telephone me-2 text-success"></i>Contact</h6>
                            <p class="lead">{{ $technicien->contact ?? 'Non disponible' }}</p>
                        </div>
                    </div>

                    <h5 class="mb-3 mt-4">Réparations effectuées ({{ $technicien->reparations->count() }})</h5>
                    @if($technicien->reparations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Véhicule</th>
                                        <th>Date</th>
                                        <th>Objet</th>
                                        <th>Coût</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($technicien->reparations as $reparation)
                                        <tr>
                                            <td>{{ $reparation->vehicle->immatriculation }}</td>
                                            <td>{{ $reparation->date->format('d/m/Y') }}</td>
                                            <td>{{ Str::limit($reparation->objet_reparation, 40) }}</td>
                                            <td><strong>{{ number_format($reparation->cout, 2) }} €</strong></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>Aucune réparation enregistrée
                        </div>
                    @endif
                </div>
                <div class="card-footer">
                    <a href="{{ route('techniciens.index') }}" class="btn btn-secondary">← Retour</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
