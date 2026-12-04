@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
    <div class="page-header">
        <h1>Espace gestionnaire</h1>
        <p>Centre Équestre Les Oliviers</p>
    </div>

    @if(session('success'))
        <div style="background-color: #E6F4EA; color: #1E4620; padding: 10px 16px; border-radius: 10px; margin-bottom: 14px; border: 1px solid #CEEAD6; font-size: 14px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background-color: #FCE8E6; color: #A50E0E; padding: 10px 16px; border-radius: 10px; margin-bottom: 14px; border: 1px solid #FAD2CF; font-size: 14px;">
            {{ session('error') }}
        </div>
    @endif

    <!-- 4 cartes de statistiques -->
    <div class="stats-grid">
        <div class="card stat-card">
            <div class="stat-label">Cavaliers</div>
            <div class="stat-value">{{ $nbCavaliers }}</div>
        </div>
        <div class="card stat-card">
            <div class="stat-label">Chevaux disponibles</div>
            <div class="stat-value">{{ $nbChevauxDisponibles }}</div>
        </div>
        <div class="card stat-card">
            <div class="stat-label">Remplissage des cours</div>
            <div class="stat-value">{{ $tauxRemplissage }}%</div>
        </div>
        <div class="card stat-card">
            <div class="stat-label">Encaissé (MAD)</div>
            <div class="stat-value">{{ number_format($totalEncaisse, 0, ',', ' ') }}</div>
        </div>
    </div>

    <!-- Onglets pour basculer sans scroller -->
    <div class="section-tabs">
        <button type="button" class="section-tab-btn active" onclick="showSection('reservations', this)">Demandes de réservation</button>
        <button type="button" class="section-tab-btn" onclick="showSection('cavaliers', this)">Cavaliers</button>
        <button type="button" class="section-tab-btn" onclick="showSection('chevaux', this)">Chevaux</button>
        <button type="button" class="section-tab-btn" onclick="showSection('activites', this)">Activités</button>
    </div>

    <!-- SECTION 1 : Demandes de réservation -->
    <div id="section-reservations" class="card section-panel">
        <h2 class="card-title">Demandes de réservation</h2>

        @if($reservations->isEmpty())
            <p class="empty-text">Aucune réservation.</p>
        @else
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--bordure); color: var(--texte-gris);">
                        <th style="padding: 8px 0;">Cavalier</th>
                        <th style="padding: 8px 0;">Séance</th>
                        <th style="padding: 8px 0;">Date demande</th>
                        <th style="padding: 8px 0;">Statut</th>
                        <th style="padding: 8px 0; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservations as $res)
                        <tr style="border-bottom: 1px solid var(--bordure);">
                            <td style="padding: 10px 0;">{{ $res->cavalier->utilisateur->prenom ?? '' }} {{ $res->cavalier->utilisateur->nom ?? '' }}</td>
                            <td style="padding: 10px 0;">{{ $res->seance->activite->libelle ?? 'Cours' }} ({{ $res->seance->date_seance ?? '' }})</td>
                            <td style="padding: 10px 0;">{{ $res->date_demande }}</td>
                            <td style="padding: 10px 0; font-weight: 600;">{{ $res->statut }}</td>
                            <td style="padding: 10px 0; text-align: right;">
                                @if($res->statut === 'en_attente')
                                    <form action="{{ route('gestionnaire.reservations.accepter', $res->id_reservation) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" style="background-color: var(--terracotta); color: white; border: none; padding: 5px 10px; border-radius: 6px; cursor: pointer; font-size: 13px;">Accepter</button>
                                    </form>
                                    <form action="{{ route('gestionnaire.reservations.refuser', $res->id_reservation) }}" method="POST" style="display:inline; margin-left: 4px;">
                                        @csrf
                                        <button type="submit" style="background-color: white; color: var(--brun-fonce); border: 1px solid var(--bordure); padding: 5px 10px; border-radius: 6px; cursor: pointer; font-size: 13px;">Refuser</button>
                                    </form>
                                @elseif($res->statut === 'acceptee')
                                    <form action="{{ route('gestionnaire.reservations.annuler', $res->id_reservation) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" style="background-color: white; color: #A50E0E; border: 1px solid #FAD2CF; padding: 5px 10px; border-radius: 6px; cursor: pointer; font-size: 13px;">Annuler</button>
                                    </form>
                                @else
                                    <span style="color: var(--texte-gris); font-size: 13px;">Traitée</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <!-- SECTION 2 : Cavaliers -->
    <div id="section-cavaliers" class="card section-panel" style="display: none;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 8px;">
            <h2 class="card-title" style="margin-bottom: 0;">Cavaliers</h2>

            <form action="{{ route('gestionnaire.cavaliers.store') }}" method="POST" style="display: flex; gap: 6px; flex-wrap: wrap;">
                @csrf
                <input type="text" name="nom_complet" placeholder="Nom complet" required style="padding: 6px 10px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px; background-color: var(--creme);">
                <select name="niveau" style="padding: 6px 10px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px;">
                    <option value="Débutant">Débutant</option>
                    <option value="Intermédiaire">Intermédiaire</option>
                    <option value="Confirmé">Confirmé</option>
                    <option value="Expérimenté">Expérimenté</option>
                </select>
                <input type="text" name="telephone" placeholder="Téléphone" style="padding: 6px 10px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px; width: 120px;">
                <input type="text" name="forfait" placeholder="Forfait" style="padding: 6px 10px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px; width: 120px;">
                <button type="submit" style="background-color: var(--terracotta); color: white; border: none; padding: 6px 14px; border-radius: 8px; cursor: pointer; font-size: 13px;">Ajouter</button>
            </form>
        </div>

        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
            <thead>
                <tr style="border-bottom: 1px solid var(--bordure); color: var(--texte-gris);">
                    <th style="padding: 8px 0;">Nom</th>
                    <th style="padding: 8px 0;">Niveau</th>
                    <th style="padding: 8px 0;">Téléphone</th>
                    <th style="padding: 8px 0;">Forfait</th>
                    <th style="padding: 8px 0; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cavaliers as $cav)
                    <tr style="border-bottom: 1px solid var(--bordure);">
                        <td style="padding: 10px 0; font-weight: 500;">{{ trim(($cav->utilisateur->prenom ?? '') . ' ' . ($cav->utilisateur->nom ?? '')) }}</td>
                        <td style="padding: 10px 0;">{{ $cav->niveau }}</td>
                        <td style="padding: 10px 0;">{{ $cav->telephone ?? '-' }}</td>
                        <td style="padding: 10px 0;">{{ $cav->forfait ?? '-' }}</td>
                        <td style="padding: 10px 0; text-align: right;">
                            <a href="{{ route('gestionnaire.cavaliers.edit', $cav->id_utilisateur) }}" style="color: var(--terracotta); text-decoration: none; margin-right: 10px; font-size: 13px;">Modifier</a>
                            <form action="{{ route('gestionnaire.cavaliers.destroy', $cav->id_utilisateur) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce cavalier ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: none; border: none; color: #A50E0E; cursor: pointer; font-size: 13px;">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- SECTION 3 : Chevaux -->
    <div id="section-chevaux" class="card section-panel" style="display: none;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 8px;">
            <h2 class="card-title" style="margin-bottom: 0;">Chevaux</h2>

            <form action="{{ route('gestionnaire.chevaux.store') }}" method="POST" style="display: flex; gap: 6px; flex-wrap: wrap;">
                @csrf
                <input type="text" name="nom" placeholder="Nom du cheval" required style="padding: 6px 10px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px; background-color: var(--creme);">
                <input type="text" name="race" placeholder="Race" style="padding: 6px 10px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px; width: 120px;">
                <input type="text" name="robe" placeholder="Robe" style="padding: 6px 10px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px; width: 110px;">
                <select name="statut" style="padding: 6px 10px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px;">
                    <option value="disponible">Disponible</option>
                    <option value="au_repos">Au repos</option>
                    <option value="blesse">Blessé</option>
                </select>
                <button type="submit" style="background-color: var(--terracotta); color: white; border: none; padding: 6px 14px; border-radius: 8px; cursor: pointer; font-size: 13px;">Ajouter</button>
            </form>
        </div>

        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
            <thead>
                <tr style="border-bottom: 1px solid var(--bordure); color: var(--texte-gris);">
                    <th style="padding: 8px 0;">Nom</th>
                    <th style="padding: 8px 0;">Race</th>
                    <th style="padding: 8px 0;">Robe</th>
                    <th style="padding: 8px 0;">Statut</th>
                    <th style="padding: 8px 0; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($chevaux as $cheval)
                    <tr style="border-bottom: 1px solid var(--bordure);">
                        <td style="padding: 10px 0; font-weight: 500;">{{ $cheval->nom }}</td>
                        <td style="padding: 10px 0;">{{ $cheval->race ?? '-' }}</td>
                        <td style="padding: 10px 0;">{{ $cheval->robe ?? '-' }}</td>
                        <td style="padding: 10px 0;">
                            <!-- Changement rapide du statut -->
                            <form action="{{ route('gestionnaire.chevaux.statut', $cheval->id_cheval) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <select name="statut" onchange="this.form.submit()" style="padding: 4px 8px; border: 1px solid var(--bordure); border-radius: 6px; font-size: 13px; background-color: var(--creme);">
                                    <option value="disponible" {{ $cheval->statut === 'disponible' ? 'selected' : '' }}>Disponible</option>
                                    <option value="au_repos" {{ $cheval->statut === 'au_repos' ? 'selected' : '' }}>Au repos</option>
                                    <option value="blesse" {{ $cheval->statut === 'blesse' ? 'selected' : '' }}>Blessé</option>
                                </select>
                            </form>
                        </td>
                        <td style="padding: 10px 0; text-align: right;">
                            <form action="{{ route('gestionnaire.chevaux.destroy', $cheval->id_cheval) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce cheval ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: none; border: none; color: #A50E0E; cursor: pointer; font-size: 13px;">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- SECTION 4 : Activités -->
    <div id="section-activites" class="card section-panel" style="display: none;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 8px;">
            <h2 class="card-title" style="margin-bottom: 0;">Activités</h2>

            <form action="{{ route('gestionnaire.activites.store') }}" method="POST" style="display: flex; gap: 6px;">
                @csrf
                <input type="text" name="libelle" placeholder="Nom de l'activité (ex: Dressage)" required style="padding: 6px 10px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px; background-color: var(--creme); width: 240px;">
                <button type="submit" style="background-color: var(--terracotta); color: white; border: none; padding: 6px 14px; border-radius: 8px; cursor: pointer; font-size: 13px;">Ajouter</button>
            </form>
        </div>

        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
            <thead>
                <tr style="border-bottom: 1px solid var(--bordure); color: var(--texte-gris);">
                    <th style="padding: 8px 0;">Libellé de l'activité</th>
                    <th style="padding: 8px 0;">Séances associées</th>
                    <th style="padding: 8px 0; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($activites as $act)
                    <tr style="border-bottom: 1px solid var(--bordure);">
                        <td style="padding: 10px 0; font-weight: 500;">{{ $act->libelle }}</td>
                        <td style="padding: 10px 0;">{{ $act->seances_count }} séance(s)</td>
                        <td style="padding: 10px 0; text-align: right;">
                            <form action="{{ route('gestionnaire.activites.destroy', $act->id_activite) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer cette activité ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: none; border: none; color: #A50E0E; cursor: pointer; font-size: 13px;">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script>
        function showSection(sectionName, btn) {
            document.querySelectorAll('.section-panel').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.section-tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById('section-' + sectionName).style.display = 'block';
            btn.classList.add('active');
        }
    </script>
@endsection