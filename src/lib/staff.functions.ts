const KEY = "equigest_staff";

type Staff = {
  id: string;
  nom: string;
  email: string;
  role: "moniteur" | "gestionnaire";
  actif: boolean;
  moi: boolean;
};

function lire(): Staff[] {
  if (typeof window === "undefined") return [];
  try {
    return JSON.parse(localStorage.getItem(KEY) ?? "[]");
  } catch {
    return [];
  }
}

function ecrire(liste: Staff[]) {
  localStorage.setItem(KEY, JSON.stringify(liste));
}

export async function creerCompteStaff({ data }: { data: { nom: string; email: string; password: string; role: "moniteur" | "gestionnaire" } }) {
  if (!data.email.endsWith("@equigest.com")) {
    throw new Error("L'email doit se terminer par @equigest.com");
  }
  ecrire([
    ...lire(),
    { id: crypto.randomUUID(), nom: data.nom, email: data.email, role: data.role, actif: true, moi: false },
  ]);
  return { ok: true };
}

export async function listerStaff(): Promise<Staff[]> {
  return lire();
}

export async function modifierStaff({ data }: { data: { id: string; role?: "moniteur" | "gestionnaire"; actif?: boolean } }) {
  ecrire(
    lire().map((s) =>
      s.id === data.id
        ? { ...s, ...(data.role && { role: data.role }), ...(data.actif !== undefined && { actif: data.actif }) }
        : s,
    ),
  );
  return { ok: true };
}