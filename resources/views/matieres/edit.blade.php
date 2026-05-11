@extends('layouts.dashboard')
@section('title', 'Modifier la matière — StudyBuddy ESB')

@section('content')
  <div class="mb-6">
    <a href="{{ route('matieres.index') }}" class="flex items-center gap-2 text-sm text-muted mb-4">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
      Retour aux matières
    </a>
    <h1 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 800;">Modifier la matière</h1>
  </div>

  <div style="max-width: 500px;">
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

        <form method="POST" action="{{ route('matieres.update', $matiere->id) }}">
          @csrf
          @method('PUT')

          <div class="form-group">
            <label class="form-label">Nom de la matière</label>
            <input type="text" name="nom" class="form-input"
              value="{{ old('nom', $matiere->nom) }}" required>
          </div>

          <button type="submit" class="btn btn-primary btn-block btn-lg mt-2">
            Enregistrer les modifications
          </button>
        </form>

        <div class="divider" style="margin-top: 1.5rem;"></div>

        <form method="POST" action="{{ route('matieres.destroy', $matiere->id) }}">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-secondary btn-block btn-sm"
            onclick="return confirm('Supprimer la matière {{ $matiere->nom }} ?')">
            Supprimer cette matière
          </button>
        </form>

      </div>
    </div>
  </div>
@endsection
