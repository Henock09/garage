@extends('templates.layout')

@section('title', 'Edit - ' . $vehicle->immatriculation)

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">
                        <i class="bi bi-pencil-square me-2"></i>
                        Modifier {{ $vehicle->immatriculation }}
                    </h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('vehicles.update', $vehicle->id) }}">
                        @csrf @method('PUT')

                        {{-- Propriétaire --}}
                        <div class="mb-3">
                            <label for="users_id" class="form-label fw-bold">Propriétaire <span class="text-danger">*</span></label>
                            <select name="users_id" id="users_id" class="form-select @error('users_id') is-invalid @enderror" required>
                                <option value="">Choisir un propriétaire...</option>
                                @forelse($users as $user)
                                    <option value="{{ $user->id }}" {{ old('users_id', $vehicle->users_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @empty
                                    <option value="" disabled>Aucun utilisateur</option>
                                @endforelse
                            </select>
                            @error('users_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Immatriculation --}}
                        <div class="mb-3">
                            <label for="immatriculation" class="form-label fw-bold">Immatriculation <span class="text-danger">*</span></label>
                            <input type="text" name="immatriculation" id="immatriculation" 
                                   class="form-control @error('immatriculation') is-invalid @enderror"
                                   value="{{ old('immatriculation', $vehicle->immatriculation) }}" required>
                            @error('immatriculation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Autres champs (identique au create mais pré-rempli) --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="marque" class="form-label">Marque <span class="text-danger">*</span></label>
                                <input type="text" name="marque" id="marque" class="form-control @error('marque') is-invalid @enderror"
                                       value="{{ old('marque', $vehicle->marque) }}" required>
                                @error('marque') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="modele" class="form-label">Modèle <span class="text-danger">*</span></label>
                                <input type="text" name="modele" id="modele" class="form-control @error('modele') is-invalid @enderror"
                                       value="{{ old('modele', $vehicle->modele) }}" required>
                                @error('modele') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- Reste des champs... (couleur, année, km, carrosserie, énergie, boite) --}}
                        {{-- Copiez les mêmes champs que create.blade.php avec old('champ', $vehicle->champ) --}}

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-check-circle me-2"></i>Mettre à jour
                            </button>
                            <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
