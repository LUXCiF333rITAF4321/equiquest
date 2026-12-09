export type Cavalier = { id: number; nom: string; niveau: string; tel: string; forfait: string };
export type Cheval = { id: number; nom: string; race: string; age: number; statut: "Disponible" | "Repos" | "Soins" };
export type Moniteur = { id: number; nom: string; specialite: string };
export type Cours = { id: number; titre: string; jour: string; heure: string; moniteur: string; niveau: string; places: number; inscrits: number; prix: number };
export type Paiement = { id: number; cavalier: string; montant: number; date: string; statut: "Payé" | "En attente" };

export const cavaliers: Cavalier[] = [
  { id: 1, nom: "Salma Benali", niveau: "Galop 3", tel: "06 12 34 56 78", forfait: "Mensuel" },
  { id: 2, nom: "Youssef Amrani", niveau: "Galop 1", tel: "06 98 76 54 32", forfait: "10 séances" },
  { id: 3, nom: "Lina Haddad", niveau: "Galop 5", tel: "06 45 67 89 01", forfait: "Annuel" },
  { id: 4, nom: "Omar Tazi", niveau: "Débutant", tel: "06 22 33 44 55", forfait: "À la séance" },
];
export const chevaux: Cheval[] = [
  { id: 1, nom: "Tonnerre", race: "Barbe", age: 9, statut: "Disponible" },
  { id: 2, nom: "Perle", race: "Arabe-barbe", age: 7, statut: "Disponible" },
  { id: 3, nom: "Sultan", race: "Pur-sang arabe", age: 12, statut: "Repos" },
  { id: 4, nom: "Nuage", race: "Poney Welsh", age: 6, statut: "Soins" },
];
export const moniteurs: Moniteur[] = [
  { id: 1, nom: "Karim Idrissi", specialite: "Saut d'obstacles" },
  { id: 2, nom: "Nadia El Fassi", specialite: "Dressage" },
];
export const cours: Cours[] = [
  { id: 1, titre: "Initiation poney", jour: "Lundi", heure: "10:00", moniteur: "Nadia El Fassi", niveau: "Débutant", places: 6, inscrits: 4, prix: 150 },
  { id: 2, titre: "Saut Galop 3", jour: "Mardi", heure: "17:00", moniteur: "Karim Idrissi", niveau: "Galop 3", places: 8, inscrits: 8, prix: 200 },
  { id: 3, titre: "Dressage avancé", jour: "Mercredi", heure: "15:00", moniteur: "Nadia El Fassi", niveau: "Galop 5", places: 5, inscrits: 2, prix: 250 },
  { id: 4, titre: "Balade en forêt", jour: "Samedi", heure: "09:00", moniteur: "Karim Idrissi", niveau: "Tous niveaux", places: 10, inscrits: 6, prix: 180 },
];
export const paiements: Paiement[] = [
  { id: 1, cavalier: "Salma Benali", montant: 800, date: "01/10/2026", statut: "Payé" },
  { id: 2, cavalier: "Youssef Amrani", montant: 1500, date: "28/09/2026", statut: "Payé" },
  { id: 3, cavalier: "Omar Tazi", montant: 150, date: "03/10/2026", statut: "En attente" },
];
