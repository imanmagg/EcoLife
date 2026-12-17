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
| Walid | Cheffe de projet / UX-UI | Organisation du projet, répartition des tâches, suivi de l'avancement, wireframes, maquettes, parcours utilisateur | [imanmagg]((https://github.com/walid-mz)) |
| Walid | Développeur / Contenu | Mise en place du site WordPress, intégration des pages, recherche et rédaction des défis, benchmark | [walid-mz](https://github.com/walid-mz) |
| Ensemble | Conception & validation | Brainstorming, identité visuelle, choix graphiques, tests, corrections, présentation finale | Walid |
| Professeur | Enseignant | Suivi pédagogique | |

## Installer le thème en local (LocalWP)

1. Vérifier que le thème **Twenty Twenty-Five** est installé (thème parent).
2. Copier ce dépôt dans `wp-content/themes/ecolife/`, puis activer **EcoLife** dans *Apparence › Thèmes*.
3. Créer une page **Ma semaine** (identifiant `ma-semaine`) : elle utilise automatiquement le modèle `page-ma-semaine`.
4. L'accueil utilise le modèle `front-page`. Les compositions sont dans *Éditeur › Compositions › EcoLife*.

## Pages et interactions

Les pages sont créées automatiquement à l'activation du thème (ou à la première visite du tableau de bord), avec le bon slug. Chaque page utilise son modèle `templates/page-{slug}.html`.

| Page | Adresse | Ce qui se passe |
|---|---|---|
| Accueil | `/` | Accroche, 3 défis du moment |
| Je commence | `/je-commence/` | Diagnostic : une question par écran, barre de progression, retour arrière, puis « On prépare tes 3 défis… » |
| Ma semaine | `/ma-semaine/` | État vide sans diagnostic ; sinon jour X sur 7, les 3 défis, bouton « J'ai réussi ce défi », jauges €, eau, CO₂ |
| Fiche défi | `/defi/?d=douche` | Détail d'un défi du catalogue, « Je relève ce défi » |
| Défi de rechange | `/defi-de-rechange/` | Raison du blocage, puis un autre défi (version simulée, sans IA) |
| Tous les défis | `/tous-les-defis/` | Catalogue et filtres (thème, Facile) |
| Mon bilan | `/mon-bilan/` | Total, jauges, cumul, profil, nouvelle semaine, fenêtre « Partager mon résultat » |
| Créer mon compte · Compte créé | `/creer-mon-compte/`, `/compte-cree/` | Formulaire validé en JavaScript (prototype : aucun compte serveur) |
| D'où viennent les chiffres ? | `/d-ou-viennent-les-chiffres/` | Sources et méthode (blocs natifs, modifiables) |
| Contact · Mentions légales | `/contact/`, `/mentions-legales/` | Texte de départ à compléter dans l'éditeur |

### Les interactions (« Quand je…, le site… »)

| Quand je… | Le site… |
|---|---|
| clique sur « Suivant » sans réponse | affiche « Choisis une réponse pour continuer. » sous la question |
| réponds aux 4 questions | affiche « On prépare tes 3 défis… » 2 s, puis Ma semaine |
| clique sur « J'ai réussi ce défi » | passe la carte en « Réussi », remplit les jauges, affiche le bandeau « Bravo… » |
| suis bloqué sur un défi | me propose un défi du même thème, avec le même gain si possible |
| choisis un filtre dans Tous les défis | n'affiche que ces défis et annonce leur nombre (aria-live) |
| envoie le formulaire de compte mal rempli | affiche un message sous chaque champ et place le focus sur le premier |
| clique sur « Partager mon résultat » | ouvre une fenêtre `<dialog>` : copier le lien ou télécharger une image |

### Données

- `data/defis.json` : le catalogue des défis, lu par `assets/js/main.js` (adresse fournie par l'objet `ECO`, écrit dans `functions.php`). Chaque chargement prévoit 4 états : chargement, affiché, vide, erreur. Le champ `precaution` d'un défi affiche un avertissement fixe, écrit par le site (jamais par l'IA), sur la carte de Ma semaine et sur la fiche du défi.
- La semaine de la personne (défis, défis réussis, réponses) et son prénom restent **dans son navigateur** (`localStorage`). Aucun e-mail ni mot de passe n'est enregistré.
- **Choix des 3 défis sans IA** (`choisirDefis()` dans `main.js`) : un défi par thème où l'habitude est la plus forte (« souvent », puis « parfois »), puis un 2e défi de ces thèmes, puis des défis « Facile » d'autres thèmes, jusqu'à 3. C'est la règle du plan B de la feuille 1 (cours Déploiement IA).
- **À faire** : vérifier les sources et calculer les gains des défis « à compléter » (`etat_source`, `gain_euros` à `null` = « Gain à calculer »).
