@extends('layouts.dashboard')
@section('title', 'Nouvelle évaluation — StudyBuddy ESB')

@section('content')
  <div class="mb-6">
    <a href="{{ route('evaluations.index') }}" class="flex items-center gap-2 text-sm text-muted mb-4">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
      Retour aux évaluations
    </a>
    <h1 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 800;">Évaluer une session</h1>
  </div>

  <div style="max-width: 600px;">
    <div class="card">
      <div class="card-body-lg">

        @if($sessions->isEmpty())
          <div class="alert alert-info">
            Aucune session effectuée à évaluer pour le moment.
            <a href="{{ route('dashboard') }}" style="font-weight: 700; color: #1d4ed8; margin-left: 0.5rem;">Retour au tableau de bord</a>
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

          <form method="POST" action="{{ route('evaluations.store') }}">
            @csrf

            <div class="form-group">
              <label class="form-label">Session à évaluer</label>
              <select name="session_id" class="form-input" required>
                <option value="">Sélectionnez la session</option>
                @foreach($sessions as $session)
                  <option value="{{ $session->id }}" {{ old('session_id') == $session->id ? 'selected' : '' }}>
                    {{ $session->demande->tuteur->utilisateur->nom_complet }} — {{ $session->demande->matiere }}
                    ({{ $session->creneau->format('d M Y') }})
                  </option>
                @endforeach
              </select>
            </div>

            <div class="form-group">
              <label class="form-label">Note (1 à 5)</label>
              <select name="note" class="form-input" required>
                <option value="">Choisissez une note</option>
                @for($i = 5; $i >= 1; $i--)
                  <option value="{{ $i }}" {{ old('note') == $i ? 'selected' : '' }}>
                    {{ $i }} / 5
                  </option>
                @endfor
              </select>
            </div>

            <div class="form-group">
              <label class="form-label">Commentaire (facultatif)</label>
              <textarea name="commentaire" rows="4" class="form-input"
                placeholder="Décrivez votre expérience avec ce tuteur...">{{ old('commentaire') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-lg mt-2">
              Soumettre l'évaluation
            </button>
          </form>

        @endif
      </div>
    </div>
  </div>
@endsection
