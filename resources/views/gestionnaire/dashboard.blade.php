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

    @if($errors->any())
        <div style="background-color: #FCE8E6; color: #A50E0E; padding: 10px 16px; border-radius: 10px; margin-bottom: 14px; border: 1px solid #FAD2CF; font-size: 13px;">
            {{ $errors->first() }}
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

    <!-- 6 onglets pour basculer sans scroller -->
    <div class="section-tabs">
        <button type="button" class="section-tab-btn active" onclick="showSection('reservations', this)">Demandes de réservation</button>
        <button type="button" class="section-tab-btn" onclick="showSection('seances', this)">Séances</button>
        <button type="button" class="section-tab-btn" onclick="showSection('paiements', this)">Paiements</button>
        <button type="button" class="section-tab-btn" onclick="showSection('cavaliers', this)">Cavaliers</button>
        <button type="button" class="section-tab-btn" onclick="showSection('chevaux', this)">Chevaux</button>
        <button type="button" class="section-tab-btn" onclick="showSection('activites', this)">Activités</button>
        <button type="button" class="section-tab-btn" onclick="showSection('moniteurs', this)">Moniteurs</button>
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

    <!-- SECTION 2 : Séances -->
    <div id="section-seances" class="card section-panel" style="display: none;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 8px;">
            <h2 class="card-title" style="margin-bottom: 0;">Séances</h2>

            <form action="{{ route('gestionnaire.seances.store') }}" method="POST" style="display: flex; gap: 6px; flex-wrap: wrap;">
                @csrf
                <select name="id_activite" required style="padding: 6px 8px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px; background-color: var(--creme);">
                    <option value="">-- Activité --</option>
                    @foreach($activites as $act)
                        <option value="{{ $act->id_activite }}">{{ $act->libelle }}</option>
                    @endforeach
                </select>
                <select name="id_moniteur" required style="padding: 6px 8px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px;">
                    <option value="">-- Moniteur --</option>
                    @foreach($moniteurs as $mon)
                        <option value="{{ $mon->id_utilisateur }}">{{ trim(($mon->utilisateur->prenom ?? '') . ' ' . ($mon->utilisateur->nom ?? '')) }}</option>
                    @endforeach
                </select>
                <input type="date" name="date_seance" required style="padding: 6px 8px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px;">
                <input type="time" name="heure_debut" required style="padding: 6px 8px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px;">
                <input type="time" name="heure_fin" required style="padding: 6px 8px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px;">
                <input type="number" name="capacite_max" placeholder="Places" min="1" value="6" required style="padding: 6px 8px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px; width: 70px;">
                <input type="number" step="0.01" name="prix" placeholder="Prix MAD" min="0" required style="padding: 6px 8px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px; width: 90px;">
                <button type="submit" style="background-color: var(--terracotta); color: white; border: none; padding: 6px 14px; border-radius: 8px; cursor: pointer; font-size: 13px;">Planifier</button>
            </form>
        </div>

        @if($seances->isEmpty())
            <p class="empty-text">Aucune séance planifiée.</p>
        @else
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--bordure); color: var(--texte-gris);">
                        <th style="padding: 8px 0;">Activité</th>
                        <th style="padding: 8px 0;">Moniteur</th>
                        <th style="padding: 8px 0;">Date & Horaire</th>
                        <th style="padding: 8px 0;">Inscrits</th>
                        <th style="padding: 8px 0;">Prix</th>
                        <th style="padding: 8px 0;">Statut</th>
                        <th style="padding: 8px 0; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($seances as $seance)
                        <tr style="border-bottom: 1px solid var(--bordure);">
                            <td style="padding: 10px 0; font-weight: 500;">{{ $seance->activite->libelle ?? '-' }}</td>
                            <td style="padding: 10px 0;">{{ trim(($seance->moniteur->utilisateur->prenom ?? '') . ' ' . ($seance->moniteur->utilisateur->nom ?? '')) }}</td>
                            <td style="padding: 10px 0;">{{ $seance->date_seance }} ({{ substr($seance->heure_debut, 0, 5) }} - {{ substr($seance->heure_fin, 0, 5) }})</td>
                            <td style="padding: 10px 0;">{{ $seance->inscrits_count }} / {{ $seance->capacite_max }}</td>
                            <td style="padding: 10px 0;">{{ number_format($seance->prix, 0, ',', ' ') }} MAD</td>
                            <td style="padding: 10px 0;">
                                <form action="{{ route('gestionnaire.seances.statut', $seance->id_seance) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="statut" onchange="this.form.submit()" style="padding: 4px 8px; border: 1px solid var(--bordure); border-radius: 6px; font-size: 13px; background-color: var(--creme);">
                                        <option value="planifiee" {{ $seance->statut === 'planifiee' ? 'selected' : '' }}>Planifiée</option>
                                        <option value="terminee" {{ $seance->statut === 'terminee' ? 'selected' : '' }}>Terminée</option>
                                        <option value="annulee" {{ $seance->statut === 'annulee' ? 'selected' : '' }}>Annulée</option>
                                    </select>
                                </form>
                            </td>
                            <td style="padding: 10px 0; text-align: right;">
                                <form action="{{ route('gestionnaire.seances.destroy', $seance->id_seance) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer cette séance ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: none; border: none; color: #A50E0E; cursor: pointer; font-size: 13px;">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <!-- SECTION 3 : Paiements -->
    <div id="section-paiements" class="card section-panel" style="display: none;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 8px;">
            <h2 class="card-title" style="margin-bottom: 0;">Paiements</h2>

            <form action="{{ route('gestionnaire.paiements.store') }}" method="POST" style="display: flex; gap: 6px; flex-wrap: wrap;">
                @csrf
                <select name="id_reservation" required style="padding: 6px 8px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px; background-color: var(--creme);">
                    <option value="">-- Réservation --</option>
                    @foreach($reservations as $res)
                        <option value="{{ $res->id_reservation }}">
                            #{{ $res->id_reservation }} - {{ trim(($res->cavalier->utilisateur->prenom ?? '') . ' ' . ($res->cavalier->utilisateur->nom ?? '')) }} ({{ $res->seance->activite->libelle ?? 'Cours' }})
                        </option>
                    @endforeach
                </select>
                <input type="number" step="0.01" name="montant" placeholder="Montant MAD" min="0" required style="padding: 6px 8px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px; width: 115px;">
                <input type="date" name="date_paiement" value="{{ date('Y-m-d') }}" required style="padding: 6px 8px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px;">
                <select name="statut" style="padding: 6px 8px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px;">
                    <option value="valide">Validé</option>
                    <option value="en_attente">En attente</option>
                    <option value="rembourse">Remboursé</option>
                </select>
                <button type="submit" style="background-color: var(--terracotta); color: white; border: none; padding: 6px 14px; border-radius: 8px; cursor: pointer; font-size: 13px;">Enregistrer</button>
            </form>
        </div>

        @if($paiements->isEmpty())
            <p class="empty-text">Aucun paiement enregistré.</p>
        @else
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--bordure); color: var(--texte-gris);">
                        <th style="padding: 8px 0;">Cavalier</th>
                        <th style="padding: 8px 0;">Cours réservé</th>
                        <th style="padding: 8px 0;">Date</th>
                        <th style="padding: 8px 0;">Montant</th>
                        <th style="padding: 8px 0;">Statut</th>
                        <th style="padding: 8px 0; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($paiements as $paiement)
                        <tr style="border-bottom: 1px solid var(--bordure);">
                            <td style="padding: 10px 0; font-weight: 500;">{{ trim(($paiement->reservation->cavalier->utilisateur->prenom ?? '') . ' ' . ($paiement->reservation->cavalier->utilisateur->nom ?? '')) }}</td>
                            <td style="padding: 10px 0;">{{ $paiement->reservation->seance->activite->libelle ?? '-' }} ({{ $paiement->reservation->seance->date_seance ?? '' }})</td>
                            <td style="padding: 10px 0;">{{ $paiement->date_paiement }}</td>
                            <td style="padding: 10px 0; font-weight: 600;">{{ number_format($paiement->montant, 0, ',', ' ') }} MAD</td>
                            <td style="padding: 10px 0;">
                                <form action="{{ route('gestionnaire.paiements.statut', $paiement->id_paiement) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="statut" onchange="this.form.submit()" style="padding: 4px 8px; border: 1px solid var(--bordure); border-radius: 6px; font-size: 13px; background-color: var(--creme);">
                                        <option value="valide" {{ $paiement->statut === 'valide' ? 'selected' : '' }}>Validé</option>
                                        <option value="en_attente" {{ $paiement->statut === 'en_attente' ? 'selected' : '' }}>En attente</option>
                                        <option value="rembourse" {{ $paiement->statut === 'rembourse' ? 'selected' : '' }}>Remboursé</option>
                                    </select>
                                </form>
                            </td>
                            <td style="padding: 10px 0; text-align: right;">
                                <form action="{{ route('gestionnaire.paiements.destroy', $paiement->id_paiement) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce paiement ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: none; border: none; color: #A50E0E; cursor: pointer; font-size: 13px;">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <!-- SECTION 4 : Cavaliers -->
    <div id="section-cavaliers" class="card section-panel" style="display: none;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 8px;">
            <h2 class="card-title" style="margin-bottom: 0;">Cavaliers</h2>

           <form action="{{ route('gestionnaire.cavaliers.store') }}" method="POST" style="display: flex; gap: 6px; flex-wrap: wrap;">
    @csrf
    <input type="text" name="nom_complet" placeholder="Nom complet" required style="padding: 6px 10px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px; background-color: var(--creme);">
    <input type="date" name="date_naissance" required title="Date de naissance" style="padding: 6px 10px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px;">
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

    <!-- SECTION 5 : Chevaux -->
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

    <!-- SECTION MONITEURS -->
    <div id="section-moniteurs" class="card section-panel" style="display: none;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 8px;">
            <h2 class="card-title" style="margin-bottom: 0;">Moniteurs</h2>

            <form action="{{ route('gestionnaire.moniteurs.store') }}" method="POST" style="display: flex; gap: 6px; flex-wrap: wrap;">
                @csrf
                <input type="text" name="prenom" placeholder="Prénom" required style="padding: 6px 10px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px; background-color: var(--creme); width: 110px;">
                <input type="text" name="nom" placeholder="Nom" required style="padding: 6px 10px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px; background-color: var(--creme); width: 110px;">
                <input type="email" name="email" placeholder="Email de connexion" required style="padding: 6px 10px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px; width: 170px;">
                <input type="password" name="mot_de_passe" placeholder="Mot de passe" required style="padding: 6px 10px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px; width: 130px;">
                <input type="text" name="specialite" placeholder="Spécialité (ex: Saut)" style="padding: 6px 10px; border: 1px solid var(--bordure); border-radius: 8px; font-size: 13px; width: 145px;">
                <button type="submit" style="background-color: var(--terracotta); color: white; border: none; padding: 6px 14px; border-radius: 8px; cursor: pointer; font-size: 13px;">Ajouter</button>
            </form>
        </div>

        @if($moniteurs->isEmpty())
            <p class="empty-text">Aucun moniteur enregistré.</p>
        @else
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--bordure); color: var(--texte-gris);">
                        <th style="padding: 8px 0;">Nom complet</th>
                        <th style="padding: 8px 0;">Email</th>
                        <th style="padding: 8px 0;">Spécialité</th>
                        <th style="padding: 8px 0; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($moniteurs as $mon)
                        <tr style="border-bottom: 1px solid var(--bordure);">
                            <td style="padding: 10px 0; font-weight: 500;">{{ trim(($mon->utilisateur->prenom ?? '') . ' ' . ($mon->utilisateur->nom ?? '')) }}</td>
                            <td style="padding: 10px 0;">{{ $mon->utilisateur->email ?? '-' }}</td>
                            <td style="padding: 10px 0;">{{ $mon->specialite ?? '-' }}</td>
                            <td style="padding: 10px 0; text-align: right;">
                                <form action="{{ route('gestionnaire.moniteurs.destroy', $mon->id_utilisateur) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce moniteur ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: none; border: none; color: #A50E0E; cursor: pointer; font-size: 13px;">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>


    <!-- SECTION 6 : Activités -->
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