const API_URL = import.meta.env.VITE_API_URL ?? "http://127.0.0.1:8000/api";

export const TOKEN_KEY = "equigest_token";

export async function api<T = any>(path: string, options: RequestInit = {}): Promise<T> {
  const token = typeof window !== "undefined" ? localStorage.getItem(TOKEN_KEY) : null;

  const res = await fetch(`${API_URL}${path}`, {
    ...options,
    headers: {
      Accept: "application/json",
      "Content-Type": "application/json",
      ...(token && { Authorization: `Bearer ${token}` }),
      ...options.headers,
    },
  });

  // Token absent ou expiré : on renvoie vers la page de connexion
  if (res.status === 401) {
    if (typeof window !== "undefined") {
      localStorage.removeItem(TOKEN_KEY);
      localStorage.removeItem("equigest_user");
      window.location.href = "/auth";
    }
    throw new Error("Session expirée, reconnectez-vous.");
  }

  const body = await res.json().catch(() => null);

  if (!res.ok) {
    // Laravel renvoie { message: "..." } (et { errors: {...} } pour la validation)
    const err: any = new Error(body?.message ?? `Erreur ${res.status}`);
    err.errors = body?.errors ?? null; // { champ: ["message", ...] } (validation Laravel)
    err.status = res.status;
    err.data = body;
    throw err;
  }

  return body as T;
}
