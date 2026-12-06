import { useState } from "react";

import { useQueryClient } from "@tanstack/react-query";
import { creerCompteStaff } from "@/lib/staff.functions";
import { Card, btn, input } from "@/components/Shell";
export function CreerStaff() {
 
  const qc = useQueryClient();
  const [nom, setNom] = useState("");
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [role, setRole] = useState("moniteur");
  const [msg, setMsg] = useState(null);
  const [loading, setLoading] = useState(false);
  const submit = async (e) => {
    e.preventDefault();
    setMsg(null);
    if (!email.toLowerCase().endsWith("@equigest.com"))
      return setMsg("L'email doit se terminer par @equigest.com");
    setLoading(true);
    try {
      await creer({ data: { nom, email, password, role } });
      setMsg(`Compte ${role} créé pour ${email}.`);
      setNom("");
      setEmail("");
      setPassword("");
      qc.invalidateQueries({ queryKey: ["staff"] });
    } catch (err) {
      setMsg(`Erreur : ${err.message}`);
    }
    setLoading(false);
  };
  return (
    <Card title="Créer un compte moniteur / gestionnaire">
      <form onSubmit={submit} className="grid gap-2 md:grid-cols-5">
        <input
          className={input}
          placeholder="Nom complet"
          required
          value={nom}
          onChange={(e) => setNom(e.target.value)}
        />
        <input
          className={input}
          type="email"
          placeholder="nom@equigest.com"
          required
          value={email}
          onChange={(e) => setEmail(e.target.value)}
        />
        <input
          className={input}
          type="password"
          placeholder="Mot de passe"
          minLength={6}
          required
          value={password}
          onChange={(e) => setPassword(e.target.value)}
        />
        <select className={input} value={role} onChange={(e) => setRole(e.target.value)}>
          <option value="moniteur">Moniteur</option>
          <option value="gestionnaire">Gestionnaire</option>
        </select>
        <button disabled={loading} className={btn}>
          {loading ? "..." : "Créer"}
        </button>
      </form>
      {msg && <p className="mt-2 text-sm text-muted-foreground">{msg}</p>}
    </Card>
  );
}
