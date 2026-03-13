@extends('templates.layout')

@section('title', 'Edit ' . $technicien->nom)

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0"><i class="bi bi-pencil me-2"></i>Modifier {{ $technicien->nom }}</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('techniciens.update', $technicien->id) }}">
                        @csrf @method('PUT')
                        
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control @error('nom') is-invalid @enderror" 
                                   name="nom" id="nom" value="{{ old('nom', $technicien->nom) }}" required>
                            <label for="nom">Nom</label>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control @error('prenom') is-invalid @enderror" 
                                   name="prenom" id="prenom" value="{{ old('prenom', $technicien->prenom) }}">
                            <label for="prenom">Prénom(s)</label>
                            @error('prenom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Reste identique au CREATE mais avec old('champ', $technicien->champ) --}}
                        <div class="form-floating mb-3">
                            <select class="form-select @error('specialite') is-invalid @enderror" name="specialite" id="specialite">
                                <option value="{{ old('specialite', $technicien->specialite) }}">Choisir une spécialité...</option>
                                <option value="Technicien en diagnostic" {{ old('specialite', $technicien->specialite) == 'Technicien en diagnostic' ? 'selected' : '' }}>Technicien en diagnostic</option>
                                <option value="Technicien en maintenance" {{ old('specialite', $technicien->specialite) == 'Technicien en maintenance' ? 'selected' : '' }}>Technicien en maintenance</option>
                                <option value="Technicien en carrosserie" {{ old('specialite', $technicien->specialite) == 'Technicien en carrosserie' ? 'selected' : '' }}>Technicien en carrosserie</option>
                                <option value="Technicien en peinture" {{ old('specialite', $technicien->specialite) == 'Technicien en peinture' ? 'selected' : '' }}>Technicien en peinture</option>
                                <option value="Technicien en esthétique" {{ old('specialite', $technicien->specialite) == 'Technicien en esthétique' ? 'selected' : '' }}>Technicien en esthétique</option>
                            </select>
                            <label for="specialite">Spécialité</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="tel" class="form-control @error('contact') is-invalid @enderror" 
                                   name="contact" id="contact" value="{{ old('contact', $technicien->contact) }}">
                            <label for="contact">Contact</label>
                        </div>

                        <div class="form-floating mb-3">
                            <select class="form-select @error('statut') is-invalid @enderror" name="statut" id="statut">
                                <option value="{{ old('statut', $technicien->statut) }}">Choisir un statut...</option>
                                <option value="apprentice" {{ old('statut', $technicien->statut) == 'apprentice' ? 'selected' : '' }}>Apprentice</option>
                                <option value="junior" {{ old('statut', $technicien->statut) == 'junior' ? 'selected' : '' }}>Junior</option>
                                <option value="senior" {{ old('statut', $technicien->statut) == 'senior' ? 'selected' : '' }}>Senior</option>
                                <option value="expert" {{ old('statut', $technicien->statut) == 'expert' ? 'selected' : '' }}>Expert</option>
                            </select>
                            <label for="statut">Statut</label>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-check-circle me-2"></i>Mettre à jour
                            </button>
                            <a href="{{ route('techniciens.show', $technicien) }}" class="btn btn-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
