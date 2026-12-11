import { useState } from "react";
import { Card, btn, input } from "@/components/Shell";
import {
    useActivites,
    useAjouterAffectation,
    useAffectations,
    useCavaliers,
    useChevaux,
    useMoniteurs,
} from "@/lib/queries";

const initialForm = {
    id_moniteur: "",
    id_cavalier: "",
    id_cheval: "",
    id_activite: "",
    date_seance: "",
    heure_debut: "",
    heure_fin: "",
};

export function Affectations() {
    const [form, setForm] = useState(initialForm);
    const moniteurs = useMoniteurs().data ?? [];
    const cavaliers = useCavaliers().data ?? [];
    const chevaux = (useChevaux().data ?? []).filter((cheval) => cheval.statut === "Disponible");
    const activites = useActivites().data ?? [];
    const affectations = useAffectations().data ?? [];
    const ajouter = useAjouterAffectation();

    const modifier = (event) => {
        const { name, value } = event.target;
        setForm((current) => ({ ...current, [name]: value }));
    };

    const enregistrer = (event) => {
        event.preventDefault();
        ajouter.mutate(
            {
                ...form,
                id_moniteur: Number(form.id_moniteur),
                id_cavalier: Number(form.id_cavalier),
                id_cheval: Number(form.id_cheval),
                id_activite: Number(form.id_activite),
            },
            { onSuccess: () => setForm(initialForm) },
        );
    };

    return (
        <Card title="Affectations / Planning">
            <div className="space-y-3">
                <form className="flex flex-wrap gap-2" onSubmit={enregistrer}>
                    <select
                        className={input}
                        name="id_moniteur"
                        value={form.id_moniteur}
                        onChange={modifier}
                        required
                    >
                        <option value="">Moniteur</option>
                        {moniteurs
                            .filter((moniteur) => moniteur.actif)
                            .map((moniteur) => (
                                <option key={moniteur.id} value={moniteur.id}>
                                    {moniteur.nom}
                                </option>
                            ))}
                    </select>
                    <select
                        className={input}
                        name="id_cavalier"
                        value={form.id_cavalier}
                        onChange={modifier}
                        required
                    >
                        <option value="">Cavalier</option>
                        {cavaliers.map((cavalier) => (
                            <option key={cavalier.id} value={cavalier.id}>
                                {cavalier.nom}
                            </option>
                        ))}
                    </select>
                    <select
                        className={input}
                        name="id_cheval"
                        value={form.id_cheval}
                        onChange={modifier}
                        required
                    >
                        <option value="">Cheval disponible</option>
                        {chevaux.map((cheval) => (
                            <option key={cheval.id} value={cheval.id}>
                                {cheval.nom}
                            </option>
                        ))}
                    </select>
                    <select
                        className={input}
                        name="id_activite"
                        value={form.id_activite}
                        onChange={modifier}
                        required
                    >
                        <option value="">Activité</option>
                        {activites.map((activite) => (
                            <option key={activite.id} value={activite.id}>
                                {activite.nom}
                            </option>
                        ))}
                    </select>
                    <input
                        className={input}
                        type="date"
                        name="date_seance"
                        value={form.date_seance}
                        onChange={modifier}
                        required
                    />
                    <input
                        className={input}
                        type="time"
                        name="heure_debut"
                        value={form.heure_debut}
                        onChange={modifier}
                        required
                    />
                    <input
                        className={input}
                        type="time"
                        name="heure_fin"
                        value={form.heure_fin}
                        onChange={modifier}
                        required
                    />
                    <button className={btn} type="submit" disabled={ajouter.isPending}>
                        Affecter
                    </button>
                </form>

                <table className="w-full text-sm">
                    <thead className="text-left text-muted-foreground">
                        <tr>
                            <th className="py-2">Date / Heure</th>
                            <th>Moniteur</th>
                            <th>Cavalier</th>
                            <th>Cheval</th>
                            <th>Activité</th>
                        </tr>
                    </thead>
                    <tbody>
                        {affectations.map((affectation) => (
                            <tr key={affectation.id} className="border-t border-border">
                                <td className="py-2">
                                    {affectation.date} · {affectation.heure_debut}–
                                    {affectation.heure_fin}
                                </td>
                                <td>{affectation.moniteur}</td>
                                <td>{affectation.cavalier}</td>
                                <td>{affectation.cheval}</td>
                                <td>{affectation.activite}</td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </Card>
    );
}
