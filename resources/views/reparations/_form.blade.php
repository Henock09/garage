{{-- Véhicule (obligatoire) --}}
<div class="mb-3">
    <label for="vehicles_id" class="form-label">Véhicule <span class="text-danger">*</span></label>
    <select name="vehicles_id" id="vehicles_id" class="form-select @error('vehicles_id') is-invalid @enderror" required>
        <option value="">Choisir un véhicule...</option>
        @foreach( $vehicles as $vehicle )
            <option value="{{ $vehicle->id }}" {{ old('vehicles_id', $reparation->vehicles_id ?? '') == $vehicle->id ? 'selected' : '' }}>
                {{ $vehicle->immatriculation ?? $vehicle->marque ?? 'Véhicule #' . $vehicle->id }} ({{ $vehicle->modele ?? '' }})
            </option>
        @endforeach
    </select>
    @error('vehicles_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Technicien (optionnel) --}}
<div class="mb-3">
    <label for="techniciens_id" class="form-label">Technicien</label>
    <select name="techniciens_id" id="techniciens_id" class="form-select @error('techniciens_id') is-invalid @enderror">
        <option value="">Aucun technicien</option>
        @foreach( $techniciens as $tech)
            <option value="{{ $tech->id }}" {{ old('techniciens_id', $reparation->techniciens_id ?? '') == $tech->id ? 'selected' : '' }}>
                {{ $tech->nom ?? 'Technicien #' . $tech->id }}
            </option>
        @endforeach
    </select>
    @error('techniciens_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Date --}}
<div class="mb-3">
    <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
    <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror"
           value="{{ old('date', isset($reparation->date) ? $reparation->date->format('Y-m-d') : '') }}" required>
    @error('date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Durée main d'œuvre --}}
<div class="mb-3">
    <label for="duree_main_oeuvre" class="form-label">Durée main d'œuvre (HH:MM)</label>
    <input type="time" name="duree_main_oeuvre" id="duree_main_oeuvre" 
           class="form-control @error('duree_main_oeuvre') is-invalid @enderror"
           value="{{ old('duree_main_oeuvre', isset($reparation->duree_main_oeuvre) ? substr($reparation->duree_main_oeuvre,0,5) : '') }}">
    @error('duree_main_oeuvre')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">Format HH:MM (ex: 02:30)</div>
</div>

{{-- Objet réparation --}}
<div class="mb-3">
    <label for="objet_reparation" class="form-label">Motif de la réparation <span class="text-danger">*</span></label>
    <textarea name="objet_reparation" id="objet_reparation" rows="4" 
              class="form-control @error('objet_reparation') is-invalid @enderror" required>{{ old('objet_reparation', $reparation->objet_reparation ?? '') }}</textarea>
    @error('objet_reparation')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Coût --}}
<div class="mb-3">
    <label for="cout" class="form-label">Coût (€) <span class="text-danger">*</span></label>
    <input type="number" name="cout" id="cout" step="0.01" min="0"
           class="form-control @error('cout') is-invalid @enderror"
           value="{{ old('cout', isset($reparation->cout) ? number_format($reparation->cout, 2, '.', '') : '') }}" required>
    @error('cout')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">{{ $buttonText ?? 'Enregistrer' }}</button>
    <a href="{{ route('reparations.index') }}" class="btn btn-secondary">Annuler</a>
</div>
