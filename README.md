# StudyBuddy ESB

> **Ensemble pour réussir à ESB**

Plateforme de tutorat académique entre pairs — Esprit School of Business (ESB)

---

## Présentation

StudyBuddy ESB est une application web Laravel permettant aux étudiants de l'ESB de :

- **Trouver un tuteur** parmi les étudiants validés par l'administration
- **Soumettre des candidatures** pour devenir tuteur
- **Planifier des sessions** de tutorat (en présentiel ou en ligne)
- **Évaluer les tuteurs** après chaque session

## Équipe

| Nom | Rôle |
|-----|------|
| Mouhib Mejri | Développeur principal |
| Alaeddine Khalledi | Développeur |
| Oussema Rebai | Développeur |
| Chedli Khammar | Développeur |
| Karam Altaher | Développeur |

**Encadrante :** Ines Ben Fraj
**Module :** Projet Tuteuré Métier — 2ème Licence BIS 5 — 2025/2026

## Stack technique

- **Framework :** Laravel (PHP)
- **Base de données :** MySQL (via phpMyAdmin)
- **Vues :** Blade (Laravel)
- **Auth :** Sessions Laravel + middleware rôles personnalisé
- **Sécurité :** CSRF, bcrypt, Eloquent ORM (anti-injection SQL)

## Installation

### Prérequis

- PHP >= 8.1
- Composer
- MySQL / XAMPP / WAMP

### Étapes

1. Cloner le dépôt et installer les dépendances

   composer install

2. Copier le fichier d'environnement et générer la clé

   cp .env.example .env
   php artisan key:generate

3. Configurer la base de données dans .env

   DB_DATABASE=studybuddy_esb
   DB_USERNAME=root
   DB_PASSWORD=

4. Importer studybuddy_esb.sql via phpMyAdmin

5. Lancer le serveur

   php artisan serve

L'application sera disponible sur http://127.0.0.1:8000

## Comptes de démonstration

| Rôle | Email | Mot de passe |
|------|-------|-------------|
| Administrateur | admin@esb.tn | password123 |
| Tuteur | tuteur@esb.tn | password123 |
| Tutoré | tutore@esb.tn | password123 |

## Structure du projet

app/Http/Controllers/  — AuthController, AdminController, TuteurController, ...
app/Models/            — Utilisateur, ProfilTuteur, Matiere, DemandeSession, ...
database/migrations/   — Schéma de la base de données
resources/views/       — Templates Blade
routes/web.php         — Toutes les routes
public/images/         — logo.png, logo_esb.svg

## Fonctionnalités

- Inscription/connexion avec validation @esb.tn
- 3 rôles : tutoré, tuteur, administrateur
- Annuaire des tuteurs paginé avec recherche et filtres
- Système de demandes de session
- Évaluations 5 étoiles post-session
- Dashboard admin avec statistiques et gestion des utilisateurs
