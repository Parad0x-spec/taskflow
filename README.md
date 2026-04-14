# TaskFlow

Application web de gestion de tâches type Trello développée avec **Laravel 12** et **Tailwind CSS** dans le cadre du projet d'évaluation ESGI Marseille.

---

## Fonctionnalités

- Authentification complète (inscription, connexion, déconnexion) via Laravel Breeze
- Tableau de bord avec statistiques (projets, tâches totales, tâches en cours, progression globale)
- Gestion de projets (CRUD complet, isolation par utilisateur)
- Gestion de tâches imbriquées dans les projets (CRUD complet)
- Statuts des tâches avec badges colorés : **À faire** (gris) · **En cours** (bleu) · **Terminé** (vert)
- Système de tags avec relation many-to-many (tags assignables aux tâches)
- Interface responsive avec Tailwind CSS

---

## Stack technique

| Technologie | Version |
|---|---|
| PHP | 8.3+ |
| Laravel | 12.x |
| Laravel Breeze | – |
| Tailwind CSS | 3.x |
| Base de données | SQLite (dev) / MySQL (prod) |

---

## Installation

### Prérequis

- PHP 8.3+
- Composer
- Node.js 20+ et npm

### Étapes

```bash
# 1. Cloner le dépôt
git clone <url-du-repo>
cd taskflow

# 2. Installer les dépendances PHP
composer install

# 3. Installer les dépendances JS
npm install

# 4. Configurer l'environnement
cp .env.example .env
php artisan key:generate

# 5. Créer la base de données (SQLite par défaut)
touch database/database.sqlite

# 6. Lancer les migrations et les seeders
php artisan migrate --seed

# 7. Compiler les assets
npm run build

# 8. Lancer le serveur de développement
php artisan serve
```

L'application est accessible sur [http://localhost:8000](http://localhost:8000).

Pour le développement avec hot-reload :

```bash
# Dans deux terminaux séparés :
php artisan serve
npm run dev
```

---

## Compte de test

| Champ | Valeur |
|---|---|
| Email | `alex.dubois@esgi.fr` |
| Mot de passe | `taskflow2024` |

Les données de démonstration incluent **5 projets** réalistes dans le contexte d'un étudiant en cybersécurité ESGI, avec des tâches et des tags associés.

### Projets seedés

| Projet | Contexte |
|---|---|
| Projet Laravel ESGI | Ce projet d'évaluation |
| Lab Proxmox Cybersec | Infrastructure de lab virtuel |
| Préparation TryHackMe | Parcours d'apprentissage pentest |
| Scripts Python Pentest | Outils d'automatisation |
| Révisions Examens ESGI | Organisation des révisions |

---

## Réinitialiser les données de démo

```bash
php artisan migrate:fresh --seed
```

---

## Structure du projet

```
app/
├── Http/Controllers/
│   ├── ProjectController.php   # CRUD projets (auth requis)
│   └── TaskController.php      # CRUD tâches (imbriqué dans projects)
├── Models/
│   ├── Project.php             # hasMany tasks, belongsTo user
│   ├── Task.php                # belongsTo project, belongsToMany tags
│   └── Tag.php                 # belongsToMany tasks
database/
├── migrations/                 # Schéma de la base de données
├── seeders/                    # Données de démonstration réalistes
└── factories/                  # Factories pour les tests
resources/views/
├── dashboard.blade.php         # Tableau de bord avec statistiques
├── projects/                   # Vues CRUD projets
└── tasks/                      # Vues CRUD tâches
```

---

## Auteur

Projet ESGI Marseille — Cours Développement Web Laravel
