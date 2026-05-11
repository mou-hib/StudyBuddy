@extends('layouts.dashboard')
@section('title', 'Modifier l\'évaluation — StudyBuddy ESB')

@section('content')
  <div class="mb-6">
    <a href="{{ route('evaluations.show', $evaluation->id) }}" class="flex items-center gap-2 text-sm text-muted mb-4">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
      Retour à l'évaluation
    </a>
    <h1 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 800;">Modifier l'évaluation</h1>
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

        <form method="POST" action="{{ route('evaluations.update', $evaluation->id) }}">
          @csrf
          @method('PUT')

          <div class="form-group">
            <label class="form-label">Note (1 à 5)</label>
            <select name="note" class="form-input" required>
              @for($i = 5; $i >= 1; $i--)
                <option value="{{ $i }}" {{ old('note', $evaluation->note) == $i ? 'selected' : '' }}>
                  {{ $i }} / 5
                </option>
              @endfor
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Commentaire (facultatif)</label>
            <textarea name="commentaire" rows="4" class="form-input"
              placeholder="Décrivez votre expérience avec ce tuteur...">{{ old('commentaire', $evaluation->commentaire) }}</textarea>
          </div>

          <button type="submit" class="btn btn-primary btn-block btn-lg mt-2">
            Enregistrer les modifications
          </button>
        </form>

        <div class="divider" style="margin-top: 1.5rem;"></div>

        <form method="POST" action="{{ route('evaluations.destroy', $evaluation->id) }}">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-secondary btn-block btn-sm"
            onclick="return confirm('Supprimer définitivement cette évaluation ?')">
            Supprimer l'évaluation
          </button>
        </form>

      </div>
    </div>
  </div>
@endsection
