import { createFileRoute } from "@tanstack/react-router";
import { useState } from "react";
import { ListeReservations } from "@/components/Reservations";
import { RoleGate } from "@/components/RoleGate";
import { Shell, Card, Badge, input } from "@/components/Shell";
import { cours, chevaux, cavaliers } from "@/lib/data";
export const Route = createFileRoute("/_authenticated/moniteur")({
  head: () => ({
    meta: [
      { title: "Espace moniteur — EQUIGEST" },
      {
        name: "description",
        content: "Planning des séances, inscrits et affectation des chevaux.",
      },
      { property: "og:title", content: "Espace moniteur — EQUIGEST" },
      { property: "og:description", content: "Le planning hebdomadaire du moniteur." },
      { property: "og:type", content: "website" },
      { name: "twitter:card", content: "summary_large_image" },
    ],
  }),
  component: () => (
    <RoleGate allow={["gestionnaire", "moniteur"]}>
      <Moniteur />
    </RoleGate>
  ),
});
function Moniteur() {
  const [moniteur, setMoniteur] = useState("Karim Idrissi");
  const [affectations, setAffectations] = useState({});
  const mesCours = cours.filter((c) => c.moniteur === moniteur);
  const dispo = chevaux.filter((h) => h.statut === "Disponible");
  const affecterCheval = (cle, cheval) => setAffectations({ ...affectations, [cle]: cheval });
  return (
    <Shell title="Espace moniteur" subtitle="Votre planning de la semaine">
      <select className={input} value={moniteur} onChange={(e) => setMoniteur(e.target.value)}>
        <option>Karim Idrissi</option>
        <option>Nadia El Fassi</option>
      </select>
      {mesCours.map((c) => (
        <Card
          key={c.id}
          title={`${c.jour} ${c.heure} — ${c.titre}`}
          action={
            <Badge>
              {c.inscrits}/{c.places} inscrits
            </Badge>
          }
        >
          <ul className="space-y-2">
            {cavaliers.slice(0, Math.min(c.inscrits, cavaliers.length)).map((cav) => {
              const cle = `${c.id}-${cav.id}`;
              return (
                <li
                  key={cle}
                  className="flex items-center justify-between border-t border-border pt-2"
                >
                  <span>
                    {cav.nom} <span className="text-xs text-muted-foreground">({cav.niveau})</span>
                  </span>
                  <select
                    className={input}
                    value={affectations[cle] ?? ""}
                    onChange={(e) => affecterCheval(cle, e.target.value)}
                  >
                    <option value="">Choisir un cheval</option>
                    {dispo.map((h) => (
                      <option key={h.id}>{h.nom}</option>
                    ))}
                  </select>
                </li>
              );
            })}
          </ul>
        </Card>
      ))}
      <ListeReservations titre="Réservations des cavaliers" lecture />
    </Shell>
  );
}
