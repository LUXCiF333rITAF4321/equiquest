@extends('layouts.app')

@section('title', 'Modifier un cavalier')

@section('content')
    <div class="page-header">
        <h1>Modifier le cavalier</h1>
    </div>

    <div class="card" style="max-width: 600px;">
        <form action="{{ route('gestionnaire.cavaliers.update', $cavalier->id_utilisateur) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 14px;">
                <label style="display:block; margin-bottom: 5px; font-size: 14px;">Nom complet</label>
                <input type="text" name="nom_complet" value="{{ old('nom_complet', trim($cavalier->utilisateur->prenom . ' ' . $cavalier->utilisateur->nom)) }}" required style="width: 100%; padding: 9px; border: 1px solid var(--bordure); border-radius: 8px;">
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display:block; margin-bottom: 5px; font-size: 14px;">Niveau</label>
                <select name="niveau" style="width: 100%; padding: 9px; border: 1px solid var(--bordure); border-radius: 8px;">
                    @foreach(['Débutant', 'Intermédiaire', 'Confirmé', 'Expérimenté'] as $niv)
                        <option value="{{ $niv }}" {{ $cavalier->niveau === $niv ? 'selected' : '' }}>{{ $niv }}</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display:block; margin-bottom: 5px; font-size: 14px;">Téléphone</label>
                <input type="text" name="telephone" value="{{ old('telephone', $cavalier->telephone) }}" style="width: 100%; padding: 9px; border: 1px solid var(--bordure); border-radius: 8px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display:block; margin-bottom: 5px; font-size: 14px;">Forfait</label>
                <input type="text" name="forfait" value="{{ old('forfait', $cavalier->forfait) }}" style="width: 100%; padding: 9px; border: 1px solid var(--bordure); border-radius: 8px;">
            </div>

            <button type="submit" style="background-color: var(--terracotta); color: white; border: none; padding: 10px 18px; border-radius: 8px; cursor: pointer;">Enregistrer</button>
            <a href="{{ route('gestionnaire.dashboard') }}" style="margin-left: 12px; color: var(--texte-gris); text-decoration: none; font-size: 14px;">Annuler</a>
        </form>
    </div>
@endsection