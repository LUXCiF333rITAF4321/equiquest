import { createFileRoute, useNavigate } from "@tanstack/react-router";
import { useState } from "react";
import { login, register } from "@/lib/auth";
import heroImg from "@/assets/hero-equestre.jpg";

export const Route = createFileRoute("/auth")({
  component: AuthPage,
});

const field = "w-full rounded-md border border-input bg-background px-3 py-2 text-sm";

// Message d'erreur Laravel sous un champ
const Err = ({ msg }) => (msg ? <p className="mt-1 text-xs text-destructive">{msg}</p> : null);

function AuthPage() {
  const navigate = useNavigate();
  const [mode, setMode] = useState("login"); // "login" | "register"
  const [form, setForm] = useState({
    prenom: "",
    nom: "",
    email: "",
    password: "",
  });
  const [error, setError] = useState("");
  const [errors, setErrors] = useState({}); // erreurs par champ (validation Laravel)
  const [loading, setLoading] = useState(false);

  const set = (k) => (e) => setForm({ ...form, [k]: e.target.value });
  const fe = (k) => errors[k]?.[0]; // première erreur du champ k

  const changerMode = (m) => {
    setMode(m);
    setError("");
    setErrors({});
  };

  const submit = async (e) => {
    e.preventDefault();
    setError("");
    setErrors({});
    setLoading(true);
    try {
      let user;
      if (mode === "register") {
        user = await register({
          prenom: form.prenom.trim(),
          nom: form.nom.trim(),
          email: form.email.trim().toLowerCase(),
          password: form.password,
        });
      } else {
        user = await login(form.email, form.password);
      }
      navigate({ to: `/${user.role}` });
    } catch (err) {
      if (err.errors) setErrors(err.errors);
      else setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  return (
    <div
      className="relative flex min-h-screen items-center justify-center bg-cover bg-center px-4 py-8"
      style={{ backgroundImage: `url(${heroImg})` }}
    >
      {/* Voile sombre pour garder le formulaire lisible */}
      <div className="absolute inset-0 bg-black/40" />

      <form
        onSubmit={submit}
        className="relative w-full max-w-sm space-y-4 rounded-xl border border-border bg-card/95 p-6 shadow-xl backdrop-blur"
      >
        <h1 className="font-display text-2xl font-semibold">
          {mode === "login" ? "Connexion" : "Créer un compte"}
        </h1>

        {mode === "register" && (
          <div className="grid grid-cols-2 gap-2">
            <div>
              <input className={field} placeholder="Prénom" required value={form.prenom} onChange={set("prenom")} />
              <Err msg={fe("prenom")} />
            </div>
            <div>
              <input className={field} placeholder="Nom" required value={form.nom} onChange={set("nom")} />
              <Err msg={fe("nom")} />
            </div>
          </div>
        )}

        <div>
          <input
            className={field}
            type="email"
            placeholder={mode === "register" ? "Email (…@gmail.com)" : "Email"}
            required
            value={form.email}
            onChange={set("email")}
          />
          <Err msg={fe("email")} />
        </div>

        <div>
          <input
            className={field}
            type="password"
            placeholder={mode === "register" ? "Mot de passe (8 caractères min.)" : "Mot de passe"}
            required
            value={form.password}
            onChange={set("password")}
          />
          <Err msg={fe("password")} />
        </div>

        {error && <p className="text-sm text-destructive">{error}</p>}

        <button
          disabled={loading}
          className="w-full rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90 disabled:opacity-60"
        >
          {loading ? "Veuillez patienter…" : mode === "login" ? "Se connecter" : "Créer mon compte"}
        </button>

        <p className="text-center text-sm text-muted-foreground">
          {mode === "login" ? (
            <>
              Pas encore de compte ?{" "}
              <button type="button" className="font-medium text-primary underline" onClick={() => changerMode("register")}>
                Créer un compte
              </button>
            </>
          ) : (
            <>
              Déjà un compte ?{" "}
              <button type="button" className="font-medium text-primary underline" onClick={() => changerMode("login")}>
                Se connecter
              </button>
            </>
          )}
        </p>
      </form>
    </div>
  );
}
