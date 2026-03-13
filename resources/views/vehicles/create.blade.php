@extends('templates.layout')  

@section('title', 'New Vehicle')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-car-front me-2"></i>
                        Enregistrer un nouveau véhicule
                    </h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('vehicles.store') }}">
                        @csrf

                        {{-- Propriétaire (obligatoire) --}}
                        <div class="mb-3">
                            <label for="users_id" class="form-label fw-bold">Propriétaire <span class="text-danger">*</span></label>
                            <select name="users_id" id="users_id" class="form-select @error('users_id') is-invalid @enderror" required>
                                <option value="">Choisir un propriétaire...</option>
                                @forelse($users as $user)
                                    <option value="{{ $user->id }}" {{ old('users_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @empty
                                    <option value="" disabled>Aucun utilisateur disponible</option>
                                @endforelse
                            </select>
                            @error('users_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Immatriculation (obligatoire + unique) --}}
                        <div class="mb-3">
                            <label for="immatriculation" class="form-label fw-bold">Immatriculation <span class="text-danger">*</span></label>
                            <input type="text" name="immatriculation" id="immatriculation" 
                                   class="form-control @error('immatriculation') is-invalid @enderror"
                                   value="{{ old('immatriculation') }}" placeholder="AB-123-CD" maxlength="20" required>
                            <div class="form-text">Format exemple : AB-123-CD</div>
                            @error('immatriculation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Marque et Modèle --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="marque" class="form-label">Marque <span class="text-danger">*</span></label>
                                <input type="text" name="marque" id="marque" 
                                       class="form-control @error('marque') is-invalid @enderror"
                                       value="{{ old('marque') }}" placeholder="Toyota" required>
                                @error('marque')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="modele" class="form-label">Modèle <span class="text-danger">*</span></label>
                                <input type="text" name="modele" id="modele" 
                                       class="form-control @error('modele') is-invalid @enderror"
                                       value="{{ old('modele') }}" placeholder="Corolla" required>
                                @error('modele')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Année et Kilométrage --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="annee" class="form-label">Année</label>
                                <input type="number" name="annee" id="annee" min="1900" max="{{ date('Y')+1 }}"
                                       class="form-control @error('annee') is-invalid @enderror"
                                       value="{{ old('annee') }}">
                                @error('annee')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="kilometrage" class="form-label">Kilométrage (km)</label>
                                <input type="number" name="kilometrage" id="kilometrage" min="0"
                                       class="form-control @error('kilometrage') is-invalid @enderror"
                                       value="{{ old('kilometrage') }}">
                                @error('kilometrage')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Carrosserie, Energie, Boîte --}}
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="carosserie" class="form-label">Carrosserie</label>
                                <select name="carosserie" id="carosserie" class="form-select @error('carosserie') is-invalid @enderror">
                                    <option value="">--</option>
                                    <option value="berline" {{ old('carosserie') == 'berline' ? 'selected' : '' }}>Berline</option>
                                    <option value="suv" {{ old('carosserie') == 'suv' ? 'selected' : '' }}>SUV</option>
                                    <option value="break" {{ old('carosserie') == 'break' ? 'selected' : '' }}>Break</option>
                                    <option value="coupe" {{ old('carosserie') == 'coupe' ? 'selected' : '' }}>Coupé</option>
                                </select>
                                @error('carosserie')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="energie" class="form-label">Énergie</label>
                                <select name="energie" id="energie" class="form-select @error('energie') is-invalid @enderror">
                                    <option value="">--</option>
                                    <option value="essence" {{ old('energie') == 'essence' ? 'selected' : '' }}>Essence</option>
                                    <option value="diesel" {{ old('energie') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                    <option value="electrique" {{ old('energie') == 'electrique' ? 'selected' : '' }}>Électrique</option>
                                    <option value="hybride" {{ old('energie') == 'hybride' ? 'selected' : '' }}>Hybride</option>
                                </select>
                                @error('energie')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="boite" class="form-label">Boîte de vitesse</label>
                                <select name="boite" id="boite" class="form-select @error('boite') is-invalid @enderror">
                                    <option value="">--</option>
                                    <option value="manuelle" {{ old('boite') == 'manuelle' ? 'selected' : '' }}>Manuelle</option>
                                    <option value="automatique" {{ old('boite') == 'automatique' ? 'selected' : '' }}>Automatique</option>
                                </select>
                                @error('boite')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Couleur --}}
                        <div class="mb-3">
                            <label for="couleur" class="form-label">Couleur</label>
                            <input type="text" name="couleur" id="couleur" maxlength="30"
                                   class="form-control @error('couleur') is-invalid @enderror"
                                   value="{{ old('couleur') }}" placeholder="Noir, Bleu, etc.">
                            @error('couleur')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2 justify-content-between">
                            <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Retour
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle me-1"></i>Enregistrer véhicule
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
