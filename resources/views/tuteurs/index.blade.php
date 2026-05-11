@extends('layouts.app')
@section('title', 'Trouver un tuteur — StudyBuddy ESB')

@section('content')
  <div class="page-header">
    <div class="container">
      <h1>Trouver un tuteur ESB</h1>
      <p>Parcourez les profils de tuteurs vérifiés et trouvez l'aide dont vous avez besoin.</p>
    </div>
  </div>

  <!-- Filters -->
  <div style="background: var(--white); border-bottom: 1px solid var(--border); padding: 1.25rem 0;">
    <div class="container">
      <form method="GET" action="{{ route('tuteurs.index') }}" class="flex gap-4 items-center flex-wrap">
        <div class="search-bar" style="flex: 1; min-width: 240px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
          <input type="text" name="search" placeholder="Rechercher par nom ou matière..." value="{{ request('search') }}">
        </div>
        <select name="subject" class="form-input" style="width: auto; min-width: 220px;" onchange="this.form.submit()">
          <option value="all" {{ request('subject', 'all') === 'all' ? 'selected' : '' }}>Toutes les matières</option>
          @foreach($matieres as $matiere)
            <option value="{{ $matiere->nom }}" {{ request('subject') === $matiere->nom ? 'selected' : '' }}>
              {{ $matiere->nom }}
            </option>
          @endforeach
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Rechercher</button>
        @if(request('search') || (request('subject') && request('subject') !== 'all'))
          <a href="{{ route('tuteurs.index') }}" class="btn btn-secondary btn-sm">Réinitialiser</a>
        @endif
      </form>
      <div class="text-xs text-muted mt-2">{{ $tuteurs->total() }} tuteur(s) disponible(s)</div>
    </div>
  </div>

  <!-- Tutor Grid -->
  <div class="container section-sm">
    @if($tuteurs->isEmpty())
      <div class="empty-state">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
        <p>Aucun tuteur trouvé pour cette recherche.</p>
        <a href="{{ route('tuteurs.index') }}" class="btn btn-secondary btn-sm mt-4">Voir tous les tuteurs</a>
      </div>
    @else
      <div class="grid grid-3">
        @foreach($tuteurs as $profil)
          @php
            $initials = $profil->utilisateur->initiales;
          @endphp
          <div class="tutor-card">
            <div class="tutor-card-top">
              <div class="avatar-lg">{{ $initials }}</div>
              <div class="tutor-card-info">
                <h3>{{ $profil->utilisateur->nom_complet }}</h3>
                <p>Tuteur ESB</p>
              </div>
              <div class="flex items-center gap-1" style="align-self: flex-start;">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="#f59e0b" stroke="#f59e0b" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                <span class="text-sm font-bold">{{ number_format($profil->note_moyenne, 1) }}</span>
              </div>
            </div>
            <div class="tutor-card-body">
              @if($profil->description)
                <p class="text-sm text-muted">{{ Str::limit($profil->description, 90) }}</p>
              @endif
              <div class="tutor-card-tags">
                @foreach($profil->matieres as $matiere)
                  <span class="tag">{{ $matiere->nom }}</span>
                @endforeach
              </div>
              <div class="tutor-card-meta">
                <span class="flex items-center gap-2">
                  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                  {{ $profil->nb_sessions }} sessions
                </span>
                <span class="status"><span class="status-dot green"></span>Disponible</span>
              </div>
            </div>
            <div class="tutor-card-footer">
              <div class="flex gap-2">
                <a href="{{ route('tuteurs.show', $profil->id) }}" class="btn btn-secondary btn-block btn-sm">Voir profil</a>
                @auth
                  @if(auth()->user()->role === 'tutoré')
                    <a href="{{ route('demande.create', ['tuteur_id' => $profil->id]) }}" class="btn btn-primary btn-block btn-sm">Demander</a>
                  @endif
                @else
                  <a href="{{ route('login') }}" class="btn btn-primary btn-block btn-sm">Demander</a>
                @endauth
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif

    @if($tuteurs->hasPages())
      <div style="display: flex; justify-content: center; margin-top: 2rem;">
        {{ $tuteurs->links() }}
      </div>
    @endif
  </div>
@endsection
