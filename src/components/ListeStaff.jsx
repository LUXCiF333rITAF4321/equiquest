import { useQuery, useQueryClient } from "@tanstack/react-query";
import { useState } from "react";
import { listerStaff, modifierStaff } from "@/lib/staff.functions";
import { Card, Badge, input } from "@/components/Shell";

export function ListeStaff() {
  const qc = useQueryClient();
  const [erreur, setErreur] = useState(null);
  const { data, isLoading } = useQuery({ queryKey: ["staff"], queryFn: () => listerStaff() });

  const maj = async (payload) => {
    setErreur(null);
    try {
      await modifierStaff({ data: payload });
      await qc.invalidateQueries({ queryKey: ["staff"] });
    } catch (e) {
      setErreur(e.message);
    }
  };

  return (
    <Card title="Comptes du personnel">
      {isLoading ? (
        <p className="text-sm text-muted-foreground">Chargement…</p>
      ) : (
        <table className="w-full text-sm">
          <thead className="text-left text-muted-foreground">
            <tr>
              <th className="py-2">Nom</th>
              <th>Email</th>
              <th>Rôle</th>
              <th>Accès</th>
              <th />
            </tr>
          </thead>
          <tbody>
            {data?.map((s) => (
              <tr key={s.id} className="border-t border-border">
                <td className="py-2 font-medium">
                  {s.nom || "—"}
                  {s.moi && " (vous)"}
                </td>
                <td>{s.email}</td>
                <td>
                  <select
                    className={input}
                    value={s.role}
                    disabled={s.moi}
                    onChange={(e) => maj({ id: s.id, role: e.target.value })}
                  >
                    <option value="moniteur">Moniteur</option>
                    <option value="gestionnaire">Gestionnaire</option>
                  </select>
                </td>
                <td>
                  <Badge>{s.actif ? "Actif" : "Désactivé"}</Badge>
                </td>
                <td className="text-right">
                  {!s.moi && (
                    <button
                      className={`text-xs ${s.actif ? "text-destructive" : "text-primary"}`}
                      onClick={() => maj({ id: s.id, actif: !s.actif })}
                    >
                      {s.actif ? "Désactiver" : "Réactiver"}
                    </button>
                  )}
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      )}
      {erreur && <p className="mt-2 text-sm text-destructive">{erreur}</p>}
    </Card>
  );
}