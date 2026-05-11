@extends('layouts.app')
@section('title', 'Demander une session — StudyBuddy ESB')

@section('content')
  <div class="page-header">
    <div class="container">
      <a href="{{ route('tuteurs.show', $tuteur->id) }}" class="flex items-center gap-2 text-sm mb-4" style="color: rgba(255,255,255,0.5);">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
        Retour au profil
      </a>
      <h1>Demander une session</h1>
      <p>Organisez une session de tutorat avec {{ $tuteur->utilisateur->nom_complet }}.</p>
    </div>
  </div>

  <div class="container section-sm" style="max-width: 720px;">
    <div class="card fade-up">
      <div class="card-body-lg">
        <!-- Tutor info -->
        <div class="flex items-center gap-4 mb-6 p-4" style="background: var(--gray-50); border-radius: var(--radius); border: 1px solid var(--border);">
          <div class="avatar-lg">{{ $tuteur->utilisateur->initiales }}</div>
          <div>
            <div class="font-bold">{{ $tuteur->utilisateur->nom_complet }}</div>
            <div class="flex flex-wrap gap-1 mt-1">
              @foreach($tuteur->matieres as $matiere)
                <span class="tag">{{ $matiere->nom }}</span>
              @endforeach
            </div>
          </div>
          <div class="flex items-center gap-1" style="margin-left: auto;">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="#f59e0b" stroke="#f59e0b" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            <span class="font-bold text-sm">{{ number_format($tuteur->note_moyenne, 1) }}</span>
          </div>
        </div>

        @if($errors->any())
          <div class="alert alert-error mb-4">
            <ul style="margin: 0; padding-left: 1rem;">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('demande.store') }}">
          @csrf
          <input type="hidden" name="tuteur_id" value="{{ $tuteur->id }}">

          <!-- Matière -->
          <div class="flex items-center gap-3 mb-4">
            <div class="feature-icon" style="width: 36px; height: 36px; margin-bottom: 0;">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            </div>
            <h2 style="font-size: 1.1rem; font-weight: 700;">Besoin académique</h2>
          </div>

          <div class="form-group">
            <label class="form-label">Matière concernée</label>
            <select name="matiere" class="form-input" required>
              <option value="">Sélectionnez la matière</option>
              @foreach($tuteur->matieres as $matiere)
                <option value="{{ $matiere->nom }}" {{ old('matiere') === $matiere->nom ? 'selected' : '' }}>
                  {{ $matiere->nom }}
                </option>
              @endforeach
              <option value="Autre" {{ old('matiere') === 'Autre' ? 'selected' : '' }}>Autre</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Objectifs de la session</label>
            <textarea name="objectifs" rows="4" class="form-input"
              placeholder="Ex: Révision des exercices du chapitre 3, préparation à l'examen de comptabilité..." required>{{ old('objectifs') }}</textarea>
          </div>

          <div class="divider"></div>

          <!-- Schedule -->
          <div class="flex items-center gap-3 mb-4">
            <div class="feature-icon" style="width: 36px; height: 36px; margin-bottom: 0;">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
            </div>
            <h2 style="font-size: 1.1rem; font-weight: 700;">Créneaux préférés</h2>
          </div>

          <div class="form-group">
            <label class="form-label">Vos disponibilités</label>
            <input type="text" name="creneaux_preferes"
              placeholder="Ex: Lundi 14h-16h, Mercredi matin"
              class="form-input" value="{{ old('creneaux_preferes') }}">
            <p class="form-hint">Le tuteur vous proposera un créneau en retour.</p>
          </div>

          <button type="submit" class="btn btn-primary btn-block btn-lg mt-4">
            Envoyer ma demande
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4z"/><path d="M22 2 11 13"/></svg>
          </button>
        </form>
      </div>
    </div>
  </div>
@endsection
