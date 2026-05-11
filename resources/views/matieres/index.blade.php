@extends('layouts.dashboard')
@section('title', 'Matières — StudyBuddy ESB')

@section('content')
  <div class="flex justify-between items-center mb-6">
    <div>
      <h1 style="font-family: var(--font-display); font-size: 1.75rem; font-weight: 800;">Matières</h1>
      <p class="text-sm text-muted mt-1">{{ count($matieres) }} matière(s) enregistrée(s)</p>
    </div>
    <a href="{{ route('matieres.create') }}" class="btn btn-primary btn-sm">Nouvelle matière</a>
  </div>

  @if(count($matieres) === 0)
    <p class="text-sm text-muted">Aucune matière pour le moment.</p>
  @else
    <div class="card">
      <div class="card-body">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Nom</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($matieres as $matiere)
                <tr>
                  <td class="font-semibold">{{ $matiere->nom }}</td>
                  <td>
                    <div class="flex gap-2">
                      <a href="{{ route('matieres.show', $matiere->id) }}" class="btn btn-ghost btn-sm">Voir</a>
                      <a href="{{ route('matieres.edit', $matiere->id) }}" class="btn btn-secondary btn-sm">Modifier</a>
                      <form method="POST" action="{{ route('matieres.destroy', $matiere->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-ghost btn-sm" style="color: var(--red-600);"
                          onclick="return confirm('Supprimer la matière {{ $matiere->nom }} ?')">
                          Supprimer
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  @endif
@endsection
