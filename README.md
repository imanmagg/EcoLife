# EcoLife

Création d'un site web proposant des défis écologiques pour aider les jeunes de **20 à 30 ans** à réduire leur impact sur l'environnement, avec création de compte pour personnaliser les défis et suivre sa progression.

## Concept

Les 20-30 ans veulent agir pour la planète mais ne savent pas par où commencer. EcoLife leur propose un **diagnostic en 4 questions**, puis **3 défis concrets par semaine** (douche plus courte, trajets à vélo, repas sans viande…). Le site suit ce qu'ils économisent **en euros et pour la planète** (CO₂, eau, plastique) avec des jauges et un bilan hebdomadaire. Un **coach IA** propose un défi de rechange quand un défi ne convient pas.

Persona principal : **Adam, 25 ans**, assistant RH, qui consulte le site sur son téléphone. D'où une conception **mobile d'abord**.

## Outils

| Besoin | Outil |
| --- | --- |
| Site et contenus | WordPress (thème enfant de **Twenty Twenty-Five**, éditeur Gutenberg) |
| Design system | `theme.json` (couleurs, polices, tailles, espacements) + CSS des composants `eco-…` |
| Développement local | LocalWP + VS Code |
| Maquettes et prototype | Figma (wireframes, design system, maquettes mobile et PC) |
| Versioning et suivi | Git, GitHub (branches, pull requests, issues, Projects) |
| Tests | DevTools (F12), Lighthouse, WAVE |

## Conventions

### Branches

- **Jamais de travail directement sur `main`** : une tâche = une branche.
- Noms courts, en minuscules, sans accent ni espace :
  - `feature/…` : nouvelle fonctionnalité ou page (ex. `feature/pages-cles`)
  - `fix/…` : correction de bug (ex. `fix/menu-mobile`)
  - `docs/…` : documentation (ex. `docs/readme-conventions`)
  - `chore/…` : rangement, configuration (ex. `chore/gitignore`)

### Commits

Un commit = une petite étape, avec un message qui commence par son type :

| Préfixe | Quand l'utiliser | Exemple |
| --- | --- | --- |
| `feat:` | ajout d'une fonctionnalité | `feat: carte eco-card avec focus clavier` |
| `fix:` | correction | `fix: défilement horizontal en 375 px` |
| `style:` | CSS, apparence sans changer le fonctionnement | `style: espacement du pied de page` |
| `docs:` | README, fiche technique | `docs: conventions de branches` |
| `chore:` | configuration, fichiers annexes | `chore: mise à jour du .gitignore` |

### Pull requests

1. Description claire : quoi, pourquoi, comment tester (+ capture si visuel).
2. Relecture par **l'autre membre** du binôme : un commentaire constructif, puis *Approve*.
3. Fusion dans `main`, puis chacun fait `git pull`.

### Sécurité

Aucun mot de passe, accès FTP, base de données ou clé d'API dans le dépôt (voir `.gitignore`).

## Suivi du projet

Les tâches sont des **issues** GitHub, rangées dans le tableau **Projects** :
**À faire → En cours → À vérifier → Terminé**.

Labels utilisés : `design`, `front-end`, `contenu`, `ia`, `bug`, `docs`.

## Équipe et répartition des tâches

| Personne | Rôle principal | Tâches | GitHub |
| --- | --- | --- | --- |
| Iman | Cheffe de projet / UX-UI | Organisation du projet, répartition des tâches, suivi de l'avancement, wireframes, maquettes, parcours utilisateur | [imanmagg](https://github.com/imanmagg) |
| Walid | Développeur / Contenu | Mise en place du site WordPress, intégration des pages, recherche et rédaction des défis, benchmark | [walid-mz](https://github.com/walid-mz) |
| Ensemble | Conception & validation | Brainstorming, identité visuelle, choix graphiques, tests, corrections, présentation finale | Iman et Walid |
| Professeur | Enseignant | Suivi pédagogique | |

## Installer le thème en local (LocalWP)

1. Vérifier que le thème **Twenty Twenty-Five** est installé (thème parent).
2. Copier ce dépôt dans `wp-content/themes/ecolife/`, puis activer **EcoLife** dans *Apparence › Thèmes*.
3. Créer une page **Ma semaine** (identifiant `ma-semaine`) : elle utilise automatiquement le modèle `page-ma-semaine`.
4. L'accueil utilise le modèle `front-page`. Les compositions sont dans *Éditeur › Compositions › EcoLife*.
