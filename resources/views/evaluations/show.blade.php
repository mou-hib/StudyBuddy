@extends('layouts.dashboard')
@section('title', 'Évaluation — StudyBuddy ESB')

@section('content')
  <div class="mb-6">
    <a href="{{ route('evaluations.index') }}" class="flex items-center gap-2 text-sm text-muted mb-4">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
      Retour aux évaluations
    </a>
    <h1 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 800;">Détails de l'évaluation</h1>
  </div>

  <div style="max-width: 700px;">
    <div class="card">
      <div class="card-body">
        <div class="flex flex-col gap-4">
          <div>
            <div class="text-xs text-muted font-semibold" style="text-transform: uppercase;">Tuteur évalué</div>
            <div class="flex items-center gap-2 mt-1">
              <div class="avatar" style="width: 32px; height: 32px; font-size: 0.7rem;">{{ $evaluation->session->demande->tuteur->utilisateur->initiales }}</div>
              <span class="font-semibold">{{ $evaluation->session->demande->tuteur->utilisateur->nom_complet }}</span>
            </div>
          </div>
          <div>
            <div class="text-xs text-muted font-semibold" style="text-transform: uppercase;">Matière</div>
            <div class="mt-1"><span class="tag">{{ $evaluation->session->demande->matiere }}</span></div>
          </div>
          <div>
            <div class="text-xs text-muted font-semibold" style="text-transform: uppercase;">Note</div>
            <div class="flex items-center gap-1 mt-1">
              @for($i = 1; $i <= 5; $i++)
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                  fill="{{ $i <= $evaluation->note ? '#f59e0b' : '#e5e7eb' }}"
                  stroke="{{ $i <= $evaluation->note ? '#f59e0b' : '#e5e7eb' }}"
                  stroke-width="2">
                  <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                </svg>
              @endfor
              <span class="font-bold ml-2">{{ $evaluation->note }}/5</span>
            </div>
          </div>
          @if($evaluation->commentaire)
            <div>
              <div class="text-xs text-muted font-semibold" style="text-transform: uppercase;">Commentaire</div>
              <p class="text-sm mt-1" style="line-height: 1.7;">{{ $evaluation->commentaire }}</p>
            </div>
          @endif
          <div>
            <div class="text-xs text-muted font-semibold" style="text-transform: uppercase;">Date d'évaluation</div>
            <p class="text-sm mt-1">{{ $evaluation->created_at->format('d M Y à H:i') }}</p>
          </div>
        </div>
      </div>
    </div>

    <div class="flex gap-2 mt-4">
      <a href="{{ route('evaluations.edit', $evaluation->id) }}" class="btn btn-primary btn-sm">Modifier</a>
      <a href="{{ route('evaluations.index') }}" class="btn btn-secondary btn-sm">Retour à la liste</a>
    </div>
  </div>
@endsection
