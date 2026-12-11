import { createFileRoute } from "@tanstack/react-router";
import { RoleGate } from "@/components/RoleGate";
import { Shell, Card, Badge, input } from "@/components/Shell";
import { useMonProfil, useMesCours, useChevauxDispo, useAffecterCheval } from "@/lib/moniteurQueries";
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
    <RoleGate allow={["moniteur"]}>
      <Moniteur />
    </RoleGate>
  ),
});
function Moniteur() {
  // Toutes ces données viennent de l'API et concernent UNIQUEMENT le moniteur connecté
  const profil = useMonProfil().data;
  const { data: cours = [], isLoading } = useMesCours();
  const dispo = useChevauxDispo().data ?? [];
  const affecter = useAffecterCheval();

  return (
    <Shell
      title="Espace moniteur"
      subtitle={profil ? `${profil.nom} — ${profil.specialite}` : "Votre planning"}
    >
      {isLoading && <p className="text-sm text-muted-foreground">Chargement…</p>}

      {!isLoading && cours.length === 0 && (
        <Card title="Mon planning">
          <p className="text-sm text-muted-foreground">
            Aucune séance ne vous est affectée pour le moment.
          </p>
        </Card>
      )}

      {cours.map((c) => (
        <Card
          key={c.id}
          title={`${c.jour} ${c.date} à ${c.heure} — ${c.titre}`}
          action={
            <Badge>
              {c.inscrits}/{c.places} inscrits
            </Badge>
          }
        >
          {c.reservations.length === 0 && (
            <p className="text-sm text-muted-foreground">Aucun cavalier inscrit.</p>
          )}
          <ul className="space-y-2">
            {c.reservations.map((r) => (
              <li
                key={r.id}
                className="flex items-center justify-between border-t border-border pt-2"
              >
                <span>
                  {r.cavalier}{" "}
                  <span className="text-xs text-muted-foreground">({r.niveau})</span>
                </span>
                {["acceptee", "confirmee"].includes(r.statut) ? (
                  <select
                    className={input}
                    value={r.id_cheval ?? ""}
                    onChange={(e) =>
                      affecter.mutate({
                        id: r.id,
                        id_cheval: e.target.value ? Number(e.target.value) : null,
                      })
                    }
                  >
                    <option value="">Choisir un cheval</option>
                    {r.id_cheval && !dispo.some((h) => h.id === r.id_cheval) && (
                      <option value={r.id_cheval}>{r.cheval}</option>
                    )}
                    {dispo.map((h) => (
                      <option key={h.id} value={h.id}>
                        {h.nom}
                      </option>
                    ))}
                  </select>
                ) : (
                  <Badge>En attente</Badge>
                )}
              </li>
            ))}
          </ul>
        </Card>
      ))}
    </Shell>
  );
}
