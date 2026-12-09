import { api } from "./api";

// Comptes du personnel : maintenant stockés dans la base de données (API Laravel)

export async function creerCompteStaff({ data }: { data: { nom: string; email: string; password: string; role?: string } }) {
  return api("/gestionnaire/staff", { method: "POST", body: JSON.stringify(data) });
}

export async function listerStaff() {
  return api("/gestionnaire/staff");
}

export async function modifierStaff({ data }: { data: { id: number | string; actif?: boolean } }) {
  const { id, ...reste } = data;
  return api(`/gestionnaire/staff/${id}`, { method: "PATCH", body: JSON.stringify(reste) });
}
