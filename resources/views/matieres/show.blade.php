@extends('layouts.dashboard')
@section('title', 'Matière — StudyBuddy ESB')

@section('content')
  <div class="mb-6">
    <a href="{{ route('matieres.index') }}" class="flex items-center gap-2 text-sm text-muted mb-4">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
      Retour aux matières
    </a>
    <h1 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 800;">{{ $matiere->nom }}</h1>
  </div>

  <div style="max-width: 500px;">
    <div class="card">
      <div class="card-body">
        <div class="flex justify-between items-center">
          <div>
            <div class="text-xs text-muted font-semibold" style="text-transform: uppercase; letter-spacing: 0.05em;">Nom de la matière</div>
            <div class="font-bold mt-1">{{ $matiere->nom }}</div>
          </div>
          <div class="flex gap-2">
            <a href="{{ route('matieres.edit', $matiere->id) }}" class="btn btn-primary btn-sm">Modifier</a>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
