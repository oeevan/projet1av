# 🎮 WishFlix

> Un catalogue de jeux vidéo où chacun garde la liste des jeux qu'il veut faire. Projet fil rouge du cours **Programmation avancée — Framework Laravel** (IUT Metz).

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-11-003545?logo=mariadb&logoColor=white)
![Docker](https://img.shields.io/badge/Sail-Docker-2496ED?logo=docker&logoColor=white)

---

## 🎯 À quoi ça sert ?

WishFlix permet de **trouver un jeu** et de **le mettre de côté** pour plus tard.

| Qui | Ce qu'il peut faire |
|---|---|
| 👀 **Visiteur** (sans compte) | parcourir le catalogue, chercher un titre, filtrer par catégorie, ouvrir une fiche |
| 🎮 **Joueur** (connecté) | tout ça, plus sa **wishlist** : ajouter et retirer des jeux |
| 🛠️ **Administrateur** | tout ça, plus le **back-office** : créer, modifier, supprimer jeux, catégories et plateformes |

---

## 🚀 Lancer le projet : 1 commande

**Seul prérequis : [Docker Desktop](https://www.docker.com/products/docker-desktop/) démarré.** PHP, Composer et Node ne sont pas nécessaires sur ta machine.

```bash
git clone https://github.com/oeevan/projet1av.git wishflix && cd wishflix && ./start.sh
```

Projet déjà téléchargé ? `./start.sh` suffit. La première fois prend quelques minutes, puis ouvre **http://localhost**.

> **Windows** : travaille dans un terminal **WSL (Ubuntu)**, avec le projet dans `~/`.

### Comptes de démonstration

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | `admin@wishflix.com` | `admin1234` |
| Joueur | `demo@wishflix.com` | `demo1234` |

Tu peux aussi créer ton propre compte (joueur) sur `/register`.

### Ensuite

| Je veux… | Commande |
|---|---|
| Relancer | `./start.sh` |
| Arrêter | `./vendor/bin/sail down` |
| Repartir d'une base neuve (⚠️ efface les données) | `./start.sh --reset` |
| Lancer les tests | `./vendor/bin/sail artisan test` |

### Ce que fait `start.sh`

1. Installe les dépendances PHP dans un conteneur (la première fois).
2. Crée le fichier `.env` à partir de `.env.example`.
3. Démarre PHP et MariaDB avec **Laravel Sail**.
4. Prépare la base (tables + données d'exemple) et compile les CSS.

### En cas de souci

| Message | Solution |
|---|---|
| `Docker n'est pas démarré` | Ouvre Docker Desktop, attends qu'il soit prêt, relance. |
| `port is already allocated` | Un autre projet utilise le port 80 ou 3306 : arrête-le, ou ajoute `APP_PORT=8080` / `FORWARD_DB_PORT=3307` dans `.env`. |
| `Permission denied` dans `vendor/` | `sudo chown -R $USER:$USER .` puis relance. |

---

## ✨ Fonctionnalités

- 🏠 **Accueil** : jeu « à la une », 6 mieux notés, catalogue paginé (9 par page), catégories par note moyenne
- 🔎 **Recherche** par titre et **filtre** par catégorie, combinables
- 📄 **Fiche jeu** sur une URL lisible (`/game/elden-ring`)
- ❤️ **Wishlist** personnelle, visible aussi sur le catalogue
- 🔐 **Comptes** : inscription, connexion, déconnexion, mots de passe hachés
- 🛠️ **Back-office** : formulaires validés, jaquette par URL ou fichier
- 🛡️ **Sécurité** : jeton CSRF, affichage échappé (XSS), requêtes à valeurs liées (injection SQL)
- 🚫 Pages **403** et **404** aux couleurs de WishFlix

---

## 🗺️ Pages

| URL | Page | Accès |
|---|---|---|
| `/` | Catalogue (`?search=`, `?category=`, `?page=`) | tous |
| `/game/{slug}` | Fiche d'un jeu | tous |
| `/register`, `/login` | Inscription, connexion | visiteur |
| `/wishlist` | Ma wishlist | connecté |
| `/games/create`, `/games/{id}/edit` | Créer / modifier un jeu | admin |
| `/categories`, `/platforms` | Catégories et plateformes | admin |

---

## 🗄️ Base de données

```
categories ──< games >──< platforms
                  └── game_platform (pivot)

users >──< games      (la wishlist, pivot game_user)
```

| Relation | Code |
|---|---|
| Un jeu a **une** catégorie | `Game::category()` → `belongsTo` |
| Une catégorie a **plusieurs** jeux | `Category::games()` → `hasMany` |
| Un jeu a **plusieurs** plateformes, et inversement | `belongsToMany`, avec la pivot `game_platform` |
| Un joueur a **plusieurs** jeux dans sa wishlist | `User::wishlist()` → `belongsToMany`, avec la pivot `game_user` |

Statut d'un jeu : enum `GameStatus` (`Released`, `Upcoming`, `EarlyAccess`).

---

## 📁 Où est quoi ?

```
app/
├── Enums/GameStatus.php                → les statuts possibles
├── Http/Controllers/                   → Game (catalogue, fiche, CRUD), Category, Platform, Wishlist, Auth/
├── Http/Requests/                      → validation des formulaires (Form Requests)
├── Models/                             → Game, Category, Platform, User
├── Policies/GamePolicy.php             → qui peut gérer les jeux
├── Providers/AppServiceProvider.php    → Gate admin, preventLazyLoading (alerte N+1)
└── Services/GameService.php            → règles métier des jeux (slug, jaquette, à la une)
database/
├── migrations/                         → structure des tables
├── factories/                          → fausses données (fake())
└── seeders/                            → remplissage de la base
resources/
├── views/                              → pages Blade (layouts/, partials/, errors/)
└── css/                                → app.css (Tailwind + DaisyUI) + un CSS par page
routes/web.php, routes/auth.php         → les URL (site, puis connexion)
tests/Feature/                          → tests automatiques
REPONSES.md                             → réponses aux questions des séances
readme/                                 → énoncés 01 à 06, fiche de révision (S1 → S6), guide de l'exercice 06
```

---

## 📖 Documents

| Fichier | À quoi il sert |
|---|---|
| [REPONSES.md](REPONSES.md) | Réponses aux questions des séances 1 à 6 |
| [readme/FICHE-COURS.md](readme/FICHE-COURS.md) | Fiche de révision, avec où voir chaque notion dans le projet |
| [readme/](readme/README.md) | Énoncés des 6 exercices et guide de l'exercice 06 |

---

## 🛠️ Commandes utiles

Préfixe : `./vendor/bin/sail` (ou `sail` avec l'alias).

| Commande | Ça fait quoi |
|---|---|
| `artisan migrate:fresh --seed` | remet la base à zéro avec des données |
| `artisan route:list` | liste les routes |
| `artisan tinker` | console PHP pour tester |
| `artisan test` | lance les tests |
| `artisan view:clear` | vide le cache des vues |

---

## 📚 Avancement du cours

- [x] **Séance 1** : installation (Sail, Git, `.env`), lecture d'une requête
- [x] **Séance 2** : routes nommées, contrôleur, layout Blade, Vite, 404 + bonus (Tailwind/DaisyUI via Vite, lien actif)
- [x] **Séance 3** : Eloquent (modèles, relations, factories, seeders) + bonus (slug, enum)
- [x] **Séance 4** : à la une, filtres, recherche, Debugbar, N+1 corrigé (30 → 13 requêtes), `withCount`, pagination + bonus (`withAvg`, `inRandomOrder`)
- [x] **Séance 5** : CRUD des jeux (CSRF, validation, `Route::resource`, Form Requests), CRUD catégories/plateformes + bonus (à la une unique, `GameService`, upload de jaquette)
- [x] **Séance 6** : connexion (Breeze), rôles, wishlist, XSS et injection SQL + bonus (inscription, `GamePolicy`, page 403) — [énoncé](readme/exercice-06-authentification-securite.md)
