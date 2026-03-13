@extends('templates.layout')

@section('title', 'New Technicien')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="bi bi-person-plus me-2"></i>Nouveau Technicien</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('techniciens.store') }}">
                        @csrf
                        
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control @error('nom') is-invalid @enderror" 
                                   name="nom" id="nom" value="{{ old('nom') }}" placeholder="Nom" required>
                            <label for="nom">Nom</label>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control @error('prenom') is-invalid @enderror" 
                                   name="prenom" id="prenom" value="{{ old('prenom') }}" placeholder="Prénom">
                            <label for="prenom">Prénom(s)</label>
                            @error('prenom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <select class="form-select @error('specialite') is-invalid @enderror" name="specialite" id="specialite">
                                <option value="">Choisir une spécialité...</option>
                                <option value="Technicien en diagnostic" {{ old('specialite') == 'Technicien en diagnostic' ? 'selected' : '' }}>Technicien en diagnostic</option>
                                <option value="Technicien en maintenance" {{ old('specialite') == 'Technicien en maintenance' ? 'selected' : '' }}>Technicien en maintenance</option>
                                <option value="Technicien en carrosserie" {{ old('specialite') == 'Technicien en carrosserie' ? 'selected' : '' }}>Technicien en carrosserie</option>
                                <option value="Technicien en peinture" {{ old('specialite') == 'Technicien en peinture' ? 'selected' : '' }}>Technicien en peinture</option>
                                <option value="Technicien en esthétique" {{ old('specialite') == 'Technicien en esthétique' ? 'selected' : '' }}>Technicien en esthétique</option>
                            </select>
                           {{--  <input type="text" class="form-control @error('specialite') is-invalid @enderror" 
                                   name="specialite" id="specialite" value="{{ old('specialite') }}" placeholder="Spécialité"> --}}
                            <label for="specialite">Spécialité</label>
                            @error('specialite')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <input type="tel" class="form-control @error('contact') is-invalid @enderror" 
                                   name="contact" id="contact" value="{{ old('contact') }}" placeholder="Contact">
                            <label for="contact">Contact (téléphone)</label>
                            @error('contact')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <select class="form-select @error('statut') is-invalid @enderror" name="statut" id="statut">
                                <option value="">Choisir un statut...</option>
                                <option value="apprentice" {{ old('statut') == 'apprentice' ? 'selected' : '' }}>Apprentice</option>
                                <option value="junior" {{ old('statut') == 'junior' ? 'selected' : '' }}>Junior</option>
                                <option value="senior" {{ old('statut') == 'senior' ? 'selected' : '' }}>Senior</option>
                                <option value="expert" {{ old('statut') == 'expert' ? 'selected' : '' }}>Expert</option>
                            </select>
                            <label for="statut">Statut</label>
                            @error('statut')    
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle me-2"></i>Enregistrer
                            </button>
                            <a href="{{ route('techniciens.index') }}" class="btn btn-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
