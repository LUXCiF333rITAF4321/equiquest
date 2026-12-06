import { Link, useNavigate } from "@tanstack/react-router";
import { useQueryClient } from "@tanstack/react-query";
import { logout } from "@/lib/auth";
import { useRole } from "@/components/RoleGate";

export function Shell({ title, subtitle, children }) {
  const { role, user } = useRole();
  const navigate = useNavigate();
  const qc = useQueryClient();
  const all = [
    { to: "/gestionnaire", label: "Gestionnaire" },
    { to: "/moniteur", label: "Moniteur" },
    { to: "/cavalier", label: "Cavalier" },
  ];
  const nav = role === "gestionnaire" ? all : all.filter((n) => n.to === `/${role}`);
  const deconnexion = async () => {
    await qc.cancelQueries();
    qc.clear();
    logout();
    navigate({ to: "/auth", replace: true });
  };
  return (
    <div className="min-h-screen bg-background">
      <header className="border-b border-border bg-card">
        <div className="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
          <Link to="/" className="font-display text-2xl font-semibold text-primary">
            EQUIGEST
          </Link>
          <nav className="flex items-center gap-1">
            {nav.map((n) => (
              <Link
                key={n.to}
                to={n.to}
                className="rounded-md px-3 py-2 text-sm text-muted-foreground hover:bg-secondary"
                activeProps={{
                  className: "rounded-md px-3 py-2 text-sm bg-primary text-primary-foreground",
                }}
              >
                {n.label}
              </Link>
            ))}
            <span className="ml-3 hidden text-xs text-muted-foreground md:inline">
              {user?.email} · {role}
            </span>
            <button
              onClick={deconnexion}
              className="ml-2 rounded-md border border-input px-3 py-2 text-sm hover:bg-secondary"
            >
              Déconnexion
            </button>
          </nav>
        </div>
      </header>
      <main className="mx-auto max-w-6xl px-6 py-10">
        <h1 className="font-display text-4xl font-semibold text-foreground">{title}</h1>
        <p className="mt-1 text-muted-foreground">{subtitle}</p>
        <div className="mt-8 space-y-8">{children}</div>
      </main>
    </div>
  );
}

export function Card({ title, children, action }) {
  return (
    <section className="rounded-xl border border-border bg-card p-6">
      <div className="mb-4 flex items-center justify-between">
        <h2 className="font-display text-xl font-semibold">{title}</h2>
        {action}
      </div>
      {children}
    </section>
  );
}

export function Stat({ label, value }) {
  return (
    <div className="rounded-xl border border-border bg-card p-5">
      <div className="text-sm text-muted-foreground">{label}</div>
      <div className="mt-1 font-display text-3xl font-semibold text-primary">{value}</div>
    </div>
  );
}

export function Badge({ children, tone = "muted" }) {
  const cls =
    tone === "ok"
      ? "bg-accent text-accent-foreground"
      : tone === "warn"
        ? "bg-destructive/15 text-destructive"
        : "bg-secondary text-secondary-foreground";
  return (
    <span className={`rounded-full px-2.5 py-0.5 text-xs font-medium ${cls}`}>{children}</span>
  );
}

export const btn =
  "rounded-md bg-primary px-3 py-1.5 text-sm font-medium text-primary-foreground hover:bg-primary/90 disabled:opacity-40";
export const input = "rounded-md border border-input bg-background px-3 py-1.5 text-sm";