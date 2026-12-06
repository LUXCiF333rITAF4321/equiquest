import { createFileRoute, Link } from "@tanstack/react-router";
import hero from "@/assets/hero-equestre.jpg";
import cours from "@/assets/cours.jpg";
import soins from "@/assets/soins.jpg";
import balade from "@/assets/balade.jpg";
import { SiteFooter } from "@/components/SiteFooter";
export const Route = createFileRoute("/")({
  head: () => ({
    meta: [
      { title: "EQUIGEST — Gestion et réservation pour centres équestres" },
      {
        name: "description",
        content:
          "Centralisez cavaliers, chevaux, moniteurs, cours, réservations et paiements de votre centre équestre.",
      },
      { property: "og:title", content: "EQUIGEST — Gestion de centres équestres" },
      {
        property: "og:description",
        content: "Une plateforme unique pour gestionnaires, moniteurs et cavaliers.",
      },
      { property: "og:type", content: "website" },
      { name: "twitter:card", content: "summary_large_image" },
    ],
  }),
  component: Index,
});
const espaces = [
  { t: "Gestionnaire", d: "Cavaliers, chevaux, moniteurs, réservations et paiements." },
  { t: "Moniteur", d: "Planning de la semaine, inscrits et affectation des chevaux." },
  { t: "Cavalier", d: "Consulter les cours et réserver sa séance en ligne." },
];
function Index() {
  return (
    <div className="min-h-screen bg-background">
      <div id="about" className="relative">
        <img
          src={hero}
          alt="Cavaliers dans un manège au coucher du soleil"
          width={1920}
          height={1088}
          className="absolute inset-0 h-full w-full object-cover"
        />
        <div className="absolute inset-0 bg-gradient-to-r from-foreground/80 via-foreground/50 to-transparent" />
        <section className="relative mx-auto max-w-6xl px-6 py-24 text-background">
          <p className="text-sm uppercase tracking-[0.3em] opacity-80">
            Plateforme pour centres équestres
          </p>
          <h1 className="mt-4 max-w-3xl font-display text-6xl font-semibold leading-tight">
            EQUIGEST — tout votre centre, dans un seul carnet.
          </h1>
          <p className="mt-6 max-w-2xl text-lg opacity-90">
            Fini le téléphone, les messages et les fichiers éparpillés. Cavaliers, chevaux,
            moniteurs, plannings, réservations et paiements réunis.
          </p>
          <div className="mt-8 flex gap-3">
            <Link
              to="/auth"
              className="rounded-md bg-primary px-6 py-3 font-medium text-primary-foreground hover:bg-primary/90"
            >
              Se connecter / Réserver
            </Link>
          </div>
          <div className="mt-16 grid gap-6 md:grid-cols-3">
            {espaces.map((e) => (
              <div
                key={e.t}
                className="rounded-xl border border-background/20 bg-background/10 p-6 backdrop-blur"
              >
                <h2 className="font-display text-2xl font-semibold">Espace {e.t}</h2>
                <p className="mt-2 text-sm opacity-85">{e.d}</p>
              </div>
            ))}
          </div>
        </section>
      </div>
      <section id="services" className="relative bg-background px-6 py-20">
        <div className="mx-auto max-w-6xl">
          <p className="text-sm uppercase tracking-[0.3em] text-primary">Nos activités</p>
          <h2 className="mt-3 font-display text-4xl font-semibold text-foreground">
            Ce que nous proposons
          </h2>
          <div className="mt-10 grid gap-8 md:grid-cols-3">
            {activites.map((a) => (
              <article
                key={a.t}
                className="overflow-hidden rounded-xl border border-border bg-card"
              >
                <img
                  src={a.img}
                  alt={a.t}
                  loading="lazy"
                  width={1024}
                  height={768}
                  className="aspect-[4/3] w-full object-cover"
                />
                <div className="p-5">
                  <h3 className="font-display text-2xl font-semibold text-card-foreground">
                    {a.t}
                  </h3>
                  <p className="mt-2 text-sm text-muted-foreground">{a.d}</p>
                </div>
              </article>
            ))}
          </div>
        </div>
      </section>
      <SiteFooter />
    </div>
  );
}
const activites = [
  {
    t: "Cours d'équitation",
    d: "Des leçons pour tous les niveaux, du débutant au Galop 5, encadrées par nos moniteurs.",
    img: cours,
  },
  {
    t: "Soins des chevaux",
    d: "Une cavalerie choyée : pansage, alimentation et suivi vétérinaire au quotidien.",
    img: soins,
  },
  {
    t: "Balades et randonnées",
    d: "Partez en balade à travers les oliveraies et les collines au coucher du soleil.",
    img: balade,
  },
];
