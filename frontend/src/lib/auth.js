import { api, TOKEN_KEY } from "./api";

const KEY = "equigest_user";

export function getUser() {
  if (typeof window === "undefined") return null;
  try {
    return JSON.parse(localStorage.getItem(KEY));
  } catch {
    return null;
  }
}

// Connexion réelle : POST /api/login -> { token, user }
export async function login(email, password, role) {
  const { token, user } = await api("/login", {
    method: "POST",
    body: JSON.stringify({ email, password, role }),
  });
  localStorage.setItem(TOKEN_KEY, token);
  localStorage.setItem(KEY, JSON.stringify(user));
  return user;
}

// Création de compte : POST /api/register -> { token, user } (rôle cavalier)
export async function register(champs) {
  const { token, user } = await api("/register", {
    method: "POST",
    body: JSON.stringify(champs),
  });
  localStorage.setItem(TOKEN_KEY, token);
  localStorage.setItem(KEY, JSON.stringify(user));
  return user;
}

export function logout() {
  // On prévient le serveur (sans attendre), puis on nettoie le navigateur
  api("/logout", { method: "POST" }).catch(() => {});
  localStorage.removeItem(TOKEN_KEY);
  localStorage.removeItem(KEY);
}
