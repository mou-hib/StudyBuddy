@extends('layouts.dashboard')
@section('title', 'Planifier une session — StudyBuddy ESB')

@section('content')
  <div class="mb-6">
    <a href="{{ route('sessions.index') }}" class="flex items-center gap-2 text-sm text-muted mb-4">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
      Retour aux sessions
    </a>
    <h1 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 800;">Planifier une session</h1>
  </div>

  <div style="max-width: 600px;">
    <div class="card">
      <div class="card-body-lg">

        @if(count($demandes_disponibles) === 0)
          <div class="alert alert-info">
            Aucune demande acceptée disponible pour planifier une session.
            <a href="{{ route('tutor.dashboard') }}" style="font-weight: 700; color: #1d4ed8; margin-left: 0.5rem;">Retour au tableau de bord</a>
          </div>
        @else

          @if($errors->any())
            <div class="alert alert-error mb-4">
              <ul style="margin: 0; padding-left: 1rem;">
                @foreach($errors->all() as $erreur)
                  <li>{{ $erreur }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form method="POST" action="{{ route('sessions.store') }}">
            @csrf

            <div class="form-group">
              <label class="form-label">Demande concernée</label>
              <select name="demande_id" class="form-input" required>
                <option value="">Sélectionnez la demande</option>
                @foreach($demandes_disponibles as $demande)
                  <option value="{{ $demande->id }}" {{ old('demande_id') == $demande->id ? 'selected' : '' }}>
                    {{ $demande->tutore->nom_complet }} — {{ $demande->matiere }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="form-group">
              <label class="form-label">Date et heure</label>
              <input type="datetime-local" name="creneau" class="form-input"
                value="{{ old('creneau') }}" required>
            </div>

            <div class="form-group">
              <label class="form-label">Lieu ou lien de réunion</label>
              <input type="text" name="lieu_ou_lien" class="form-input"
                placeholder="Ex : Bibliothèque ESB salle 3, ou https://meet.google.com/..."
                value="{{ old('lieu_ou_lien') }}">
              <p class="form-hint">Laissez vide si à confirmer ultérieurement.</p>
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-lg mt-2">
              Planifier la session
            </button>
          </form>

        @endif
      </div>
    </div>
  </div>
@endsection
