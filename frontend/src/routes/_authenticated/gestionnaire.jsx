import { createFileRoute } from "@tanstack/react-router";
import { useState } from "react";
import { ListeReservations } from "@/components/Reservations";
import { RoleGate } from "@/components/RoleGate";
import { CreerStaff } from "@/components/CreerStaff";
import { ListeStaff } from "@/components/ListeStaff";
import { Affectations } from "@/components/Affectations";
import { Shell, Card, Stat, Badge, btn, input } from "@/components/Shell";
import {
  useCavaliers,
  useChevaux,
  useMoniteurs,
  useCours,
  usePaiements,
  useAjouterCavalier,
  useSupprimerCavalier,
  useStatutCheval,
  useValiderPaiement,
} from "@/lib/queries";
export const Route = createFileRoute("/_authenticated/gestionnaire")({
  head: () => ({
    meta: [
      { title: "Espace gestionnaire — EQUIGEST" },
      {
        name: "description",
        content: "Gérez cavaliers, chevaux, moniteurs, cours et paiements de votre centre.",
      },
      { property: "og:title", content: "Espace gestionnaire — EQUIGEST" },
      {
        property: "og:description",
        content: "Tableau de bord du gestionnaire de centre équestre.",
      },
      { property: "og:type", content: "website" },
      { name: "twitter:card", content: "summary_large_image" },
    ],
  }),
  component: () => (
    <RoleGate allow={["gestionnaire"]}>
      <Gestionnaire />
    </RoleGate>
  ),
});
function Gestionnaire() {
  // Données venant de l'API Laravel
  const cavaliers = useCavaliers().data ?? [];
  const chevaux = useChevaux().data ?? [];
  const moniteurs = useMoniteurs().data ?? [];
  const cours = useCours().data ?? [];
  const paiements = usePaiements().data ?? [];

  const ajouter = useAjouterCavalier();
  const supprimer = useSupprimerCavalier();
  const statutCheval = useStatutCheval();
  const valider = useValiderPaiement();

  const [nom, setNom] = useState("");
  const [niveau, setNiveau] = useState("Débutant");
  const ajouterCavalier = () => {
    if (!nom.trim()) return;
    ajouter.mutate({ nom, niveau }, { onSuccess: () => setNom("") });
  };
  const supprimerCavalier = (id) => supprimer.mutate(id);
  const changerStatutCheval = (id, statut) => statutCheval.mutate({ id, statut });
  const validerPaiement = (id) => valider.mutate(id);

  const ca = paiements.filter((p) => p.statut === "Payé").reduce((s, p) => s + p.montant, 0);
  const totalPlaces = cours.reduce((s, c) => s + c.places, 0);
  const tauxRemplissage = totalPlaces
    ? Math.round((cours.reduce((s, c) => s + c.inscrits, 0) / totalPlaces) * 100)
    : 0;
  return (
    <Shell title="Espace gestionnaire" subtitle="Centre Équestre Les Oliviers">
      <div className="grid gap-4 md:grid-cols-4">
        <Stat label="Cavaliers" value={cavaliers.length} />
        <Stat
          label="Chevaux disponibles"
          value={chevaux.filter((h) => h.statut === "Disponible").length}
        />
        <Stat label="Remplissage des cours" value={`${tauxRemplissage}%`} />
        <Stat label="Encaissé (MAD)" value={ca} />
      </div>

      <CreerStaff />
      <ListeStaff />

      <ListeReservations titre="Demandes de réservation" gestion />
      <Affectations />

      <Card
        title="Cavaliers"
        action={
          <div className="flex gap-2">
            <input
              className={input}
              placeholder="Nom complet"
              value={nom}
              onChange={(e) => setNom(e.target.value)}
            />
            <select className={input} value={niveau} onChange={(e) => setNiveau(e.target.value)}>
              {["Débutant", "Galop 1", "Galop 3", "Galop 5"].map((n) => (
                <option key={n}>{n}</option>
              ))}
            </select>
            <button className={btn} onClick={ajouterCavalier}>
              Ajouter
            </button>
          </div>
        }
      >
        <table className="w-full text-sm">
          <thead className="text-left text-muted-foreground">
            <tr>
              <th className="py-2">Nom</th>
              <th>Niveau</th>
              <th>Téléphone</th>
              <th>Forfait</th>
              <th />
            </tr>
          </thead>
          <tbody>
            {cavaliers.map((c) => (
              <tr key={c.id} className="border-t border-border">
                <td className="py-2 font-medium">{c.nom}</td>
                <td>{c.niveau}</td>
                <td>{c.tel}</td>
                <td>{c.forfait}</td>
                <td className="text-right">
                  <button
                    className="text-destructive text-xs"
                    onClick={() => supprimerCavalier(c.id)}
                  >
                    Supprimer
                  </button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </Card>

      <div className="grid gap-8 md:grid-cols-2">
        <Card title="Cavalerie">
          <ul className="space-y-3">
            {chevaux.map((h) => (
              <li key={h.id} className="flex items-center justify-between">
                <div>
                  <div className="font-medium">{h.nom}</div>
                  <div className="text-xs text-muted-foreground">
                    {h.race} · {h.robe}
                  </div>
                </div>
                <select
                  className={input}
                  value={h.statut}
                  onChange={(e) => changerStatutCheval(h.id, e.target.value)}
                >
                  <option>Disponible</option>
                  <option>Repos</option>
                  <option>Soins</option>
                </select>
              </li>
            ))}
          </ul>
        </Card>
        <Card title="Paiements">
          <ul className="space-y-3">
            {paiements.map((p) => (
              <li key={p.id} className="flex items-center justify-between">
                <div>
                  <div className="font-medium">{p.cavalier}</div>
                  <div className="text-xs text-muted-foreground">
                    {p.date} · {p.montant} MAD
                  </div>
                </div>
                {p.statut === "Payé" ? (
                  <Badge tone="ok">Payé</Badge>
                ) : (
                  <button className={btn} onClick={() => validerPaiement(p.id)}>
                    Valider
                  </button>
                )}
              </li>
            ))}
          </ul>
        </Card>
      </div>

      <Card title="Moniteurs">
        <div className="flex flex-wrap gap-4">
          {moniteurs.map((m) => (
            <div key={m.id} className="rounded-lg bg-secondary px-4 py-3">
              <div className="font-medium">{m.nom}</div>
              <div className="text-xs text-muted-foreground">{m.specialite}</div>
            </div>
          ))}
        </div>
      </Card>
    </Shell>
  );
}
