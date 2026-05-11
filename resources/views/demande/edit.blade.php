@extends('layouts.dashboard')
@section('title', 'Modifier la demande — StudyBuddy ESB')

@section('content')
  <div class="mb-6">
    <a href="{{ route('demande.show', $demande->id) }}" class="flex items-center gap-2 text-sm text-muted mb-4">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
      Retour aux détails
    </a>
    <h1 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 800;">Modifier la demande</h1>
  </div>

  <div style="max-width: 700px;">
    <div class="card">
      <div class="card-body-lg">

        @if($errors->any())
          <div class="alert alert-error mb-4">
            <ul style="margin: 0; padding-left: 1rem;">
              @foreach($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('demande.update', $demande->id) }}">
          @csrf
          @method('PUT')

          <div class="form-group">
            <label class="form-label">Matière concernée</label>
            <select name="matiere" class="form-input" required>
              <option value="">Sélectionnez la matière</option>
              @foreach($matieres as $matiere)
                <option value="{{ $matiere->nom }}"
                  {{ old('matiere', $demande->matiere) === $matiere->nom ? 'selected' : '' }}>
                  {{ $matiere->nom }}
                </option>
              @endforeach
              <option value="Autre" {{ old('matiere', $demande->matiere) === 'Autre' ? 'selected' : '' }}>Autre</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Objectifs de la session</label>
            <textarea name="objectifs" rows="5" class="form-input" required>{{ old('objectifs', $demande->objectifs) }}</textarea>
          </div>

          <div class="form-group">
            <label class="form-label">Créneaux préférés</label>
            <input type="text" name="creneaux_preferes" class="form-input"
              placeholder="Ex : Lundi 14h-16h, Mercredi matin"
              value="{{ old('creneaux_preferes', $demande->creneaux_preferes) }}">
          </div>

          <button type="submit" class="btn btn-primary btn-block btn-lg mt-2">
            Enregistrer les modifications
          </button>
        </form>

        <div class="divider" style="margin-top: 1.5rem;"></div>

        <form method="POST" action="{{ route('demande.destroy', $demande->id) }}">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-secondary btn-block btn-sm"
            onclick="return confirm('Supprimer définitivement cette demande ?')">
            Supprimer la demande
          </button>
        </form>

      </div>
    </div>
  </div>
@endsection
