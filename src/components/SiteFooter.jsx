import { useState } from "react";
import { z } from "zod";
import { Facebook, Instagram, Linkedin, Mail, Phone, X } from "lucide-react";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
const emailSchema = z.string().trim().email("Veuillez saisir une adresse email valide.").max(254);
const navigationLinks = [
  { label: "Accueil", href: "/" },
  { label: "À propos", href: "/#about" },
  { label: "Services", href: "/#services" },
  { label: "Contact", href: "#contact" },
];
const socialLinks = [
  { label: "Instagram", href: "https://www.instagram.com/", Icon: Instagram },
  { label: "Facebook", href: "https://www.facebook.com/", Icon: Facebook },
  { label: "LinkedIn", href: "https://www.linkedin.com/", Icon: Linkedin },
  { label: "X", href: "https://x.com/", Icon: X },
];
export function SiteFooter() {
  const [email, setEmail] = useState("");
  const [feedback, setFeedback] = useState(null);
  const handleNewsletterSubmit = (event) => {
    event.preventDefault();
    const result = emailSchema.safeParse(email);
    if (!result.success) {
      setFeedback({ type: "error", message: "Veuillez saisir une adresse email valide." });
      return;
    }
    setFeedback({
      type: "info",
      message: "La newsletter n’est pas encore connectée. Votre inscription n’a pas été envoyée.",
    });
  };
  return (
    <footer id="contact" className="border-t border-border bg-card">
      <div className="mx-auto max-w-6xl px-6 py-12 md:py-14">
        <div className="grid gap-10 sm:grid-cols-2 lg:grid-cols-[1.25fr_0.8fr_1fr_1.3fr] lg:gap-8">
          <div>
            <a
              href="/"
              className="inline-flex rounded-sm font-display text-3xl font-semibold text-primary transition-opacity hover:opacity-80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
            >
              EQUIGEST
            </a>
            <p className="mt-3 max-w-xs text-sm leading-6 text-muted-foreground">
              Le quotidien de votre centre équestre, réuni au même endroit.
            </p>
            <div className="mt-5 flex items-center gap-2">
              {socialLinks.map(({ label, href, Icon }) => (
                <a
                  key={label}
                  href={href}
                  target="_blank"
                  rel="noreferrer"
                  aria-label={label}
                  className="inline-flex size-9 items-center justify-center rounded-full border border-border text-muted-foreground transition-colors hover:border-primary hover:bg-primary hover:text-primary-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                >
                  <Icon aria-hidden="true" size={16} />
                </a>
              ))}
            </div>
          </div>

          <nav aria-label="Navigation de pied de page">
            <h2 className="text-sm font-semibold text-foreground">Navigation</h2>
            <ul className="mt-4 space-y-3">
              {navigationLinks.map((link) => (
                <li key={link.label}>
                  <a
                    href={link.href}
                    className="text-sm text-muted-foreground transition-colors hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                  >
                    {link.label}
                  </a>
                </li>
              ))}
            </ul>
          </nav>

          <div>
            <h2 className="text-sm font-semibold text-foreground">Nous contacter</h2>
            <ul className="mt-4 space-y-3 text-sm text-muted-foreground">
              <li>
                <a
                  href="mailto:contact@equigest.fr"
                  className="inline-flex items-center gap-2 transition-colors hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                >
                  <Mail aria-hidden="true" size={16} />
                  <span>Équipe : contact@equigest.fr</span>
                </a>
              </li>
              <li className="pl-6">
                <a
                  href="mailto:equigest@gmail.com"
                  className="transition-colors hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                >
                  Cavaliers : equigest@gmail.com
                </a>
              </li>
              <li className="inline-flex items-center gap-2">
                <Phone aria-hidden="true" size={16} />
                <span>+212 XX XX XX XX XX</span>
              </li>
            </ul>
          </div>

          <div>
            <h2 className="text-sm font-semibold text-foreground">La lettre EQUIGEST</h2>
            <p className="mt-2 text-sm leading-6 text-muted-foreground">
              Recevez nos nouvelles et conseils pour votre centre.
            </p>
            <form
              className="mt-4 flex flex-col gap-2 sm:flex-row"
              onSubmit={handleNewsletterSubmit}
              noValidate
            >
              <label className="sr-only" htmlFor="footer-newsletter-email">
                Votre adresse email
              </label>
              <Input
                id="footer-newsletter-email"
                type="email"
                autoComplete="email"
                maxLength={254}
                placeholder="Votre adresse email"
                value={email}
                onChange={(event) => {
                  setEmail(event.target.value);
                  setFeedback(null);
                }}
                aria-invalid={feedback?.type === "error"}
                aria-describedby="footer-newsletter-feedback"
                className="min-w-0 flex-1 bg-background"
              />
              <Button type="submit" className="shrink-0">
                S’abonner
              </Button>
            </form>
            {feedback && (
              <p
                id="footer-newsletter-feedback"
                className={`mt-2 text-sm ${feedback.type === "error" ? "text-destructive" : "text-muted-foreground"}`}
                role={feedback.type === "error" ? "alert" : "status"}
              >
                {feedback.message}
              </p>
            )}
          </div>
        </div>

        <div className="mt-10 flex flex-col gap-4 border-t border-border pt-5 text-sm text-muted-foreground sm:flex-row sm:items-center sm:justify-between">
          <p>© {new Date().getFullYear()} EQUIGEST. Tous droits réservés.</p>
          <nav aria-label="Informations légales" className="flex flex-wrap gap-x-5 gap-y-2">
            <a
              href="#privacy-policy"
              aria-label="Politique de confidentialité, page à venir"
              className="transition-colors hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
            >
              Politique de confidentialité
            </a>
            <a
              href="#terms-and-conditions"
              aria-label="Conditions générales, page à venir"
              className="transition-colors hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
            >
              Conditions générales
            </a>
          </nav>
        </div>
      </div>
    </footer>
  );
}
