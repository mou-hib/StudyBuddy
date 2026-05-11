@extends('layouts.app')
@section('title', 'Contact — StudyBuddy ESB')

@section('content')
  <div class="page-header">
    <div class="container">
      <h1>Contact</h1>
      <p>Une question ? Contactez l'équipe StudyBuddy ESB.</p>
    </div>
  </div>

  <div class="container section-sm" style="max-width: 700px;">
    <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
      <div class="card">
        <div class="card-body">
          <h4 class="font-bold mb-2">Email</h4>
          <a href="mailto:support@studybuddy.esb.tn" class="text-sm" style="color: var(--primary);">support@studybuddy.esb.tn</a>
        </div>
      </div>
      <div class="card">
        <div class="card-body">
          <h4 class="font-bold mb-2">Établissement</h4>
          <p class="text-sm text-muted">Esprit School of Business<br>Tunis, Tunisie</p>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-body-lg">
        <h3 class="font-bold mb-4">Envoyer un message</h3>

        @if(session('success'))
          <x-alerte type="success" :message="session('success')" />
        @endif

        <form method="POST" action="{{ route('contact.envoyer') }}">
          @csrf
          <div class="form-group">
            <label class="form-label">Nom complet</label>
            <input type="text" name="nom" class="form-input" placeholder="Votre nom" value="{{ old('nom') }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-input" placeholder="votre@email.com" value="{{ old('email') }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Message</label>
            <textarea name="message" class="form-input" rows="5" placeholder="Votre message..." required>{{ old('message') }}</textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-block btn-lg mt-2">Envoyer le message</button>
        </form>
      </div>
    </div>
  </div>
@endsection
