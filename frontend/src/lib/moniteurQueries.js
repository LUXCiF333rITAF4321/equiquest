import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query";
import { api } from "./api";

// Espace moniteur : l'API ne renvoie que les données du moniteur connecté
export const useMonProfil = () =>
  useQuery({ queryKey: ["mon-profil"], queryFn: () => api("/moniteur/profil") });
export const useMesCours = () =>
  useQuery({ queryKey: ["mes-cours"], queryFn: () => api("/moniteur/cours") });
export const useChevauxDispo = () =>
  useQuery({ queryKey: ["chevaux-dispo"], queryFn: () => api("/moniteur/chevaux") });

export const useAffecterCheval = () => {
  const qc = useQueryClient();
  return useMutation({
    mutationFn: ({ id, id_cheval }) =>
      api(`/moniteur/reservations/${id}/cheval`, {
        method: "PATCH",
        body: JSON.stringify({ id_cheval }),
      }),
    onSuccess: () => qc.invalidateQueries({ queryKey: ["mes-cours"] }),
    onError: (e) => alert(e.message),
  });
};
