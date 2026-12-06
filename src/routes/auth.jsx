import { createFileRoute, useNavigate } from "@tanstack/react-router";
import { useState } from "react";
import { login } from "@/lib/auth";
import heroImg from "@/assets/hero-equestre.jpg";

export const Route = createFileRoute("/auth")({
  component: AuthPage,
});

const field = "w-full rounded-md border border-input bg-background px-3 py-2 text-sm";

function AuthPage() {
  const navigate = useNavigate();
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [role, setRole] = useState("gestionnaire");

  const submit = async (e) => {
    e.preventDefault();
    await login(email, password, role);
    navigate({ to: `/${role}` });
  };

  return (
    <div
      className="relative flex min-h-screen items-center justify-center bg-cover bg-center px-4"
      style={{ backgroundImage: `url(${heroImg})` }}
    >
      {/* Voile sombre pour garder le formulaire lisible */}
      <div className="absolute inset-0 bg-black/40" />

      <form
        onSubmit={submit}
        className="relative w-full max-w-sm space-y-4 rounded-xl border border-border bg-card/95 p-6 shadow-xl backdrop-blur"
      >
        <h1 className="font-display text-2xl font-semibold">Connexion</h1>
        <input
          className={field}
          type="email"
          placeholder="Email"
          required
          value={email}
          onChange={(e) => setEmail(e.target.value)}
        />
        <input
          className={field}
          type="password"
          placeholder="Mot de passe"
          required
          value={password}
          onChange={(e) => setPassword(e.target.value)}
        />
        <select className={field} value={role} onChange={(e) => setRole(e.target.value)}>
          <option value="gestionnaire">Gestionnaire</option>
          <option value="moniteur">Moniteur</option>
          <option value="cavalier">Cavalier</option>
        </select>
        <button className="w-full rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90">
          Se connecter
        </button>
      </form>
    </div>
  );
}