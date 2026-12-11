import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query";
import { api } from "./api";

// ----- Lectures -----
export const useCavaliers = () =>
  useQuery({ queryKey: ["cavaliers"], queryFn: () => api("/gestionnaire/cavaliers") });
export const useChevaux = () =>
  useQuery({ queryKey: ["chevaux"], queryFn: () => api("/gestionnaire/chevaux") });
export const useMoniteurs = () =>
  useQuery({ queryKey: ["moniteurs"], queryFn: () => api("/gestionnaire/moniteurs") });
export const usePaiements = () =>
  useQuery({ queryKey: ["paiements"], queryFn: () => api("/gestionnaire/paiements") });
export const useCours = () => useQuery({ queryKey: ["cours"], queryFn: () => api("/cours") });
export const useActivites = () =>
  useQuery({ queryKey: ["activites"], queryFn: () => api("/gestionnaire/activites") });
export const useAffectations = () =>
  useQuery({ queryKey: ["affectations"], queryFn: () => api("/gestionnaire/affectations") });

// ----- Écritures : après chaque action on recharge la liste concernée -----
function useAction(fn, keyToRefresh) {
  const qc = useQueryClient();
  return useMutation({
    mutationFn: fn,
    onSuccess: () => qc.invalidateQueries({ queryKey: [keyToRefresh] }),
    onError: (e) => alert(e.message),
  });
}

export const useAjouterCavalier = () =>
  useAction(
    (body) => api("/gestionnaire/cavaliers", { method: "POST", body: JSON.stringify(body) }),
    "cavaliers",
  );
// Suppression d'un cavalier : si le serveur répond 409 (il a des réservations),
// on demande confirmation puis on renvoie la requête avec ?force=1.
export const useSupprimerCavalier = () => {
  const qc = useQueryClient();
  return useMutation({
    mutationFn: async (id) => {
      try {
        return await api(`/gestionnaire/cavaliers/${id}`, { method: "DELETE" });
      } catch (e) {
        const nb = e.data?.reservations;
        if (e.status === 409 && nb && window.confirm(
          `Ce cavalier a ${nb} réservation(s). Supprimer aussi ses réservations et ses paiements ?`,
        )) {
          return api(`/gestionnaire/cavaliers/${id}?force=1`, { method: "DELETE" });
        }
        throw e;
      }
    },
    onSuccess: () => {
      qc.invalidateQueries({ queryKey: ["cavaliers"] });
      qc.invalidateQueries({ queryKey: ["paiements"] });
    },
    // 409 annulé par l'utilisateur : pas d'alerte
    onError: (e) => {
      if (e.status !== 409) alert(e.message);
    },
  });
};
export const useStatutCheval = () =>
  useAction(
    ({ id, statut }) =>
      api(`/gestionnaire/chevaux/${id}/statut`, { method: "PATCH", body: JSON.stringify({ statut }) }),
    "chevaux",
  );
export const useValiderPaiement = () =>
  useAction((id) => api(`/gestionnaire/paiements/${id}/valider`, { method: "PATCH" }), "paiements");

export const useAjouterAffectation = () => {
  const qc = useQueryClient();
  return useMutation({
    mutationFn: (body) =>
      api("/gestionnaire/affectations", { method: "POST", body: JSON.stringify(body) }),
    onSuccess: () => {
      qc.invalidateQueries({ queryKey: ["affectations"] });
      qc.invalidateQueries({ queryKey: ["cours"] });
    },
    onError: (e) => alert(e.message),
  });
};
