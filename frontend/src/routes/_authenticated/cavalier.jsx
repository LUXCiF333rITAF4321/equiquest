import { createFileRoute } from "@tanstack/react-router";
import { useState } from "react";
import { FormulaireReservation, ListeReservations } from "@/components/Reservations";
import { RoleGate } from "@/components/RoleGate";
import { Shell, Card, Badge, btn } from "@/components/Shell";
import { cours as c0 } from "@/lib/data";
export const Route = createFileRoute("/_authenticated/cavalier")({
  head: () => ({
    meta: [
      { title: "Espace cavalier — EQUIGEST" },
      {
        name: "description",
        content: "Consultez les cours et réservez votre séance d'équitation.",
      },
      { property: "og:title", content: "Espace cavalier — EQUIGEST" },
      { property: "og:description", content: "Réservez vos cours d'équitation en ligne." },
      { property: "og:type", content: "website" },
      { name: "twitter:card", content: "summary_large_image" },
    ],
  }),
  component: () => (
    <RoleGate allow={["gestionnaire", "cavalier"]}>
      <Cavalier />
    </RoleGate>
  ),
});
function Cavalier() {
  const [cours, setCours] = useState(c0);
  const [mesReservations, setMesReservations] = useState([]);
  const [filtre, setFiltre] = useState("Tous");
  const reserverCours = (id) => {
    setCours(cours.map((c) => (c.id === id ? { ...c, inscrits: c.inscrits + 1 } : c)));
    setMesReservations([...mesReservations, id]);
  };
  const annulerReservation = (id) => {
    setCours(cours.map((c) => (c.id === id ? { ...c, inscrits: c.inscrits - 1 } : c)));
    setMesReservations(mesReservations.filter((r) => r !== id));
  };
  const liste = filtre === "Tous" ? cours : cours.filter((c) => c.niveau === filtre);
  return (
    <Shell title="Espace cavalier" subtitle="Trouvez et réservez votre prochaine séance">
      <FormulaireReservation />
      <ListeReservations titre="Mes demandes de réservation" />
      <div className="flex gap-2">
        {["Tous", "Débutant", "Galop 3", "Galop 5", "Tous niveaux"].map((n) => (
          <button
            key={n}
            onClick={() => setFiltre(n)}
            className={`rounded-full px-3 py-1 text-sm ${filtre === n ? "bg-primary text-primary-foreground" : "bg-secondary"}`}
          >
            {n}
          </button>
        ))}
      </div>
      <div className="grid gap-6 md:grid-cols-2">
        {liste.map((c) => {
          const reserve = mesReservations.includes(c.id);
          const complet = c.inscrits >= c.places;
          return (
            <Card
              key={c.id}
              title={c.titre}
              action={
                complet && !reserve ? (
                  <Badge tone="warn">Complet</Badge>
                ) : (
                  <Badge tone="ok">{c.places - c.inscrits} places</Badge>
                )
              }
            >
              <p className="text-sm text-muted-foreground">
                {c.jour} à {c.heure} · {c.moniteur} · {c.niveau}
              </p>
              <div className="mt-4 flex items-center justify-between">
                <span className="font-display text-2xl font-semibold">{c.prix} MAD</span>
                {reserve ? (
                  <button
                    className="text-sm text-destructive"
                    onClick={() => annulerReservation(c.id)}
                  >
                    Annuler ma réservation
                  </button>
                ) : (
                  <button className={btn} disabled={complet} onClick={() => reserverCours(c.id)}>
                    Réserver
                  </button>
                )}
              </div>
            </Card>
          );
        })}
      </div>
      <Card title="Mes réservations">
        {mesReservations.length === 0 ? (
          <p className="text-sm text-muted-foreground">Aucune réservation pour le moment.</p>
        ) : (
          <ul className="space-y-1 text-sm">
            {mesReservations.map((id) => {
              const c = cours.find((x) => x.id === id);
              return (
                <li key={id}>
                  ✓ {c.titre} — {c.jour} {c.heure}
                </li>
              );
            })}
          </ul>
        )}
      </Card>
    </Shell>
  );
}
