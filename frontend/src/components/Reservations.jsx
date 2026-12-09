import { useState } from "react";
import { useQuery, useQueryClient } from "@tanstack/react-query";
import { Card, Badge, btn } from "@/components/Shell";
import { cours } from "@/lib/data";

const field = "w-full rounded-md border border-input bg-background px-3 py-2 text-sm";

// Stockage temporaire (sans backend)
const KEY = "equigest_reservations";
function lire() {
  if (typeof window === "undefined") return [];
  try {
    return JSON.parse(localStorage.getItem(KEY)) ?? [];
  } catch {
    return [];
  }
}
function ecrire(liste) {
  localStorage.setItem(KEY, JSON.stringify(liste));
}

export function useReservations() {
  return useQuery({
    queryKey: ["reservations"],
    queryFn: async () =>
      lire().sort((a, b) => String(a.date_seance).localeCompare(String(b.date_seance))),
  });
}

export function FormulaireReservation() {
  const qc = useQueryClient();
  const [f, setF] = useState({
    nom: "",
    telephone: "",
    cours: cours[0]?.titre ?? "",
    date_seance: "",
    niveau: "Débutant",
    message: "",
  });
  const [ok, setOk] = useState(null);
  const [envoi, setEnvoi] = useState(false);
  const set = (k) => (e) => setF({ ...f, [k]: e.target.value });

  const envoyerReservation = async (e) => {
    e.preventDefault();
    setEnvoi(true);
    ecrire([
      ...lire(),
      { id: crypto.randomUUID(), ...f, message: f.message || null, statut: "En attente" },
    ]);
    setEnvoi(false);
    setOk("Réservation envoyée ! Elle sera confirmée par le centre.");
    setF({ ...f, date_seance: "", message: "" });
    qc.invalidateQueries({ queryKey: ["reservations"] });
  };

  return (
    <Card title="Formulaire de réservation">
      <form onSubmit={envoyerReservation} className="grid gap-4 md:grid-cols-2">
        <input className={field} placeholder="Nom complet" required value={f.nom} onChange={set("nom")} />
        <input className={field} placeholder="Téléphone" required value={f.telephone} onChange={set("telephone")} />
        <select className={field} value={f.cours} onChange={set("cours")}>
          {cours.map((c) => (
            <option key={c.id}>{c.titre}</option>
          ))}
        </select>
        <input
          className={field}
          type="date"
          required
          min={new Date().toISOString().slice(0, 10)}
          value={f.date_seance}
          onChange={set("date_seance")}
        />
        <select className={field} value={f.niveau} onChange={set("niveau")}>
          {["Débutant", "Galop 1", "Galop 3", "Galop 5"].map((n) => (
            <option key={n}>{n}</option>
          ))}
        </select>
        <textarea
          className={`${field} md:col-span-2`}
          rows={3}
          placeholder="Message (optionnel)"
          value={f.message}
          onChange={set("message")}
        />
        <div className="flex items-center gap-4 md:col-span-2">
          <button className={btn} disabled={envoi}>
            {envoi ? "Envoi..." : "Réserver"}
          </button>
          {ok && <span className="text-sm text-muted-foreground">{ok}</span>}
        </div>
      </form>
    </Card>
  );
}

export function ListeReservations({ titre, gestion = false, lecture = false }) {
  const qc = useQueryClient();
  const { data, isLoading } = useReservations();

  const confirmerReservation = async (id, statut) => {
    ecrire(lire().map((r) => (r.id === id ? { ...r, statut } : r)));
    qc.invalidateQueries({ queryKey: ["reservations"] });
  };

  const annulerReservation = async (id) => {
    ecrire(lire().filter((r) => r.id !== id));
    qc.invalidateQueries({ queryKey: ["reservations"] });
  };

  return (
    <Card title={titre}>
      {isLoading ? (
        <p className="text-sm text-muted-foreground">Chargement...</p>
      ) : !data?.length ? (
        <p className="text-sm text-muted-foreground">Aucune réservation.</p>
      ) : (
        <ul className="space-y-3">
          {data.map((r) => (
            <li
              key={r.id}
              className="flex flex-wrap items-center justify-between gap-2 border-t border-border pt-3"
            >
              <div>
                <div className="font-medium">
                  {r.cours} — {new Date(r.date_seance).toLocaleDateString("fr-FR")}
                </div>
                <div className="text-xs text-muted-foreground">
                  {r.nom} · {r.telephone} · {r.niveau}
                  {r.message ? ` · « ${r.message} »` : ""}
                </div>
              </div>
              <div className="flex items-center gap-2">
                <Badge tone={r.statut === "Confirmée" ? "ok" : r.statut === "Refusée" ? "warn" : "muted"}>
                  {r.statut}
                </Badge>
                {gestion && r.statut === "En attente" && (
                  <>
                    <button className={btn} onClick={() => confirmerReservation(r.id, "Confirmée")}>
                      Confirmer
                    </button>
                    <button className="text-xs text-destructive" onClick={() => confirmerReservation(r.id, "Refusée")}>
                      Refuser
                    </button>
                  </>
                )}
                {!gestion && !lecture && (
                  <button className="text-xs text-destructive" onClick={() => annulerReservation(r.id)}>
                    Annuler
                  </button>
                )}
              </div>
            </li>
          ))}
        </ul>
      )}
    </Card>
  );
}