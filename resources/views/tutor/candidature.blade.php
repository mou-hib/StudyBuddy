@extends('layouts.app')
@section('title', 'Devenir Tuteur — StudyBuddy ESB')

@section('content')
  <div class="page-header">
    <div class="container">
      <h1>Devenir tuteur ESB</h1>
      <p>Partagez vos connaissances et aidez vos pairs à progresser.</p>
    </div>
  </div>

  <div class="container section-sm" style="max-width: 720px;">
    <!-- Steps -->
    <div class="flex justify-center mb-8">
      <div class="steps">
        <div class="step active"><span class="step-num">1</span><span>Candidature</span></div>
        <div class="step-line"></div>
        <div class="step"><span class="step-num">2</span><span>Validation</span></div>
        <div class="step-line"></div>
        <div class="step"><span class="step-num">3</span><span>Actif</span></div>
      </div>
    </div>

    <div class="card fade-up">
      <div class="card-body-lg">
        @if($errors->any())
          <div class="alert alert-error mb-4">
            <ul style="margin: 0; padding-left: 1rem;">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('tutor.candidature.store') }}">
          @csrf

          <!-- Section matières -->
          <div class="flex items-center gap-3 mb-4">
            <div class="feature-icon" style="width: 36px; height: 36px; margin-bottom: 0;">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            </div>
            <h2 style="font-size: 1.1rem; font-weight: 700;">Matières que vous pouvez enseigner</h2>
          </div>

          <div class="form-group">
            <label class="form-label">Sélectionnez vos matières (au moins une)</label>
            <div class="flex flex-wrap gap-3">
              @foreach($matieres as $matiere)
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; padding: 0.4rem 0.85rem; border: 1.5px solid var(--gray-200); border-radius: var(--radius-full); font-size: 0.8rem; font-weight: 500; transition: all 0.2s;"
                       onclick="this.style.background = this.querySelector('input').checked ? 'var(--red-50)' : ''; this.style.borderColor = this.querySelector('input').checked ? 'var(--primary)' : 'var(--gray-200)'; this.style.color = this.querySelector('input').checked ? 'var(--primary)' : '';">
                  <input type="checkbox" name="matieres[]" value="{{ $matiere->id }}"
                    {{ in_array($matiere->id, old('matieres', [])) ? 'checked' : '' }}
                    style="accent-color: var(--primary);">
                  {{ $matiere->nom }}
                </label>
              @endforeach
            </div>
            @error('matieres')
              <p class="form-hint" style="color: var(--red-600);">{{ $message }}</p>
            @enderror
          </div>

          <div class="divider"></div>

          <!-- Description -->
          <div class="flex items-center gap-3 mb-4">
            <div class="feature-icon" style="width: 36px; height: 36px; margin-bottom: 0;">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <h2 style="font-size: 1.1rem; font-weight: 700;">Description pédagogique</h2>
          </div>

          <div class="form-group">
            <label class="form-label">Décrivez votre approche et vos points forts</label>
            <textarea name="description" class="form-input" rows="5"
              placeholder="Ex : Je suis en 3ème année Licence, spécialisé en comptabilité. Mon approche est axée sur des cas pratiques tirés des examens précédents...">{{ old('description') }}</textarea>
            <p class="form-hint">Cette description sera visible sur votre profil tuteur.</p>
            @error('description')
              <p class="form-hint" style="color: var(--red-600);">{{ $message }}</p>
            @enderror
          </div>

          <button type="submit" class="btn btn-primary btn-block btn-lg mt-4">
            Soumettre ma candidature
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </button>
        </form>
      </div>
    </div>

    <div class="alert alert-info mt-4 fade-up delay-2">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
      Votre candidature sera examinée par l'administration avant activation.
    </div>
  </div>
@endsection
