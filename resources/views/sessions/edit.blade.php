@extends('layouts.dashboard')
@section('title', 'Modifier la session — StudyBuddy ESB')

@section('content')
  <div class="mb-6">
    <a href="{{ route('sessions.show', $session->id) }}" class="flex items-center gap-2 text-sm text-muted mb-4">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
      Retour à la session
    </a>
    <h1 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 800;">Modifier la session</h1>
  </div>

  <div style="max-width: 600px;">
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

        <form method="POST" action="{{ route('sessions.update', $session->id) }}">
          @csrf
          @method('PUT')

          <div class="form-group">
            <label class="form-label">Date et heure</label>
            <input type="datetime-local" name="creneau" class="form-input"
              value="{{ old('creneau', $session->creneau->format('Y-m-d\TH:i')) }}" required>
          </div>

          <div class="form-group">
            <label class="form-label">Lieu ou lien de réunion</label>
            <input type="text" name="lieu_ou_lien" class="form-input"
              placeholder="Ex : Bibliothèque ESB salle 3, ou https://meet.google.com/..."
              value="{{ old('lieu_ou_lien', $session->lieu_ou_lien) }}">
          </div>

          <div class="form-group">
            <label class="form-label">Statut de la session</label>
            <select name="statut" class="form-input" required>
              <option value="planifiée" {{ old('statut', $session->statut) === 'planifiée' ? 'selected' : '' }}>Planifiée</option>
              <option value="effectuée" {{ old('statut', $session->statut) === 'effectuée' ? 'selected' : '' }}>Effectuée</option>
              <option value="annulée" {{ old('statut', $session->statut) === 'annulée' ? 'selected' : '' }}>Annulée</option>
            </select>
          </div>

          <button type="submit" class="btn btn-primary btn-block btn-lg mt-2">
            Enregistrer les modifications
          </button>
        </form>

        <div class="divider" style="margin-top: 1.5rem;"></div>

        <form method="POST" action="{{ route('sessions.destroy', $session->id) }}">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-secondary btn-block btn-sm"
            onclick="return confirm('Supprimer définitivement cette session ?')">
            Supprimer la session
          </button>
        </form>

      </div>
    </div>
  </div>
@endsection
