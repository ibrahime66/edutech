# PROJET EduTech — Résumé

> Plateforme d'apprentissage en ligne (LMS) · Laravel 11 · Tailwind CSS 3 · Alpine.js

---

## Qu'est-ce que c'est ?

EduTech est une application web complète de gestion de cours en ligne développée par **TechNova Solutions**. Elle permet à des enseignants africains de créer et monétiser leurs cours, à des étudiants de se former à leur rythme, et à un administrateur de superviser la plateforme.

---

## Les 3 rôles

### 👤 Admin
- Vue d'ensemble de la plateforme (KPI, graphiques Chart.js)
- Gestion des utilisateurs (créer, éditer, suspendre/réactiver)
- Gestion des catégories (hiérarchie parent/enfant)
- **Validation des cours** : examiner le contenu, approuver ou rejeter avec motif
- Notifications en temps réel (cloche navbar)

### 👨‍🏫 Enseignant
- Créer des cours (titre, description, catégorie, niveau, langue, prix, image)
- Organiser le contenu en **modules → leçons** (vidéo, texte, PDF, lien externe)
- Soumettre un cours pour validation admin
- Créer des **quiz** (QCM, Vrai/Faux, réponse courte) liés à un module ou au cours
- **Statistiques** : progression des étudiants, inscriptions par mois, taux de complétion
- Notifications : inscriptions étudiants, approbation/rejet de cours

### 🎓 Étudiant
- Parcourir le **catalogue** avec filtres (catégorie, niveau, langue, durée, tri)
- S'inscrire à un cours (gratuit ou payant)
- Visionner les leçons (lecteur vidéo, visionneuse PDF, contenu texte riche)
- Suivre sa **progression** (barre de pourcentage, graphiques)
- Passer des **quiz** avec limite de temps et tentatives max
- Obtenir un **certificat PDF** à la complétion (vérifiable via UUID public)

---

## Fonctionnalités clés

| Fonctionnalité | Détail |
|---|---|
| Auth complète | Register, Login, Email vérification, Reset password (Breeze) |
| Dark Mode | Toggle persistant (localStorage), anti-FOUC, Charts adaptatifs |
| Upload vidéo | Jusqu'à 512 Mo — stockage local Laravel |
| Certificats | Génération PDF asynchrone (Job + Queue) · UUID unique · Page de vérification publique |
| Notifications | Base de données + Email · Cloche temps réel navbar |
| Autocomplétion | Recherche de cours avec suggestions AJAX |
| Progress tracking | Par leçon, par cours, temps passé en secondes |
| Responsive | Mobile-first, menu hamburger, grilles adaptatives |

---

## Pages par rôle

### Admin (`/admin/*`)
- `/admin/dashboard` — KPI + 3 graphiques (Chart.js)
- `/admin/users` — liste, créer, éditer, voir, suspendre/réactiver
- `/admin/categories` — CRUD hiérarchique
- `/admin/courses` — liste cours en attente + historique
- `/admin/courses/{id}/review` — examen détaillé + score qualité + approuver/rejeter

### Teacher (`/teacher/*`)
- `/teacher/dashboard` — 6 KPI + cours récents + inscriptions récentes
- `/teacher/courses` — liste avec statuts + actions
- `/teacher/courses/create` & `/edit` — formulaire + gestion modules/leçons
- `/teacher/courses/{id}/show` — vue détaillée + arborescence
- `/teacher/quizzes` — liste, créer, éditer (avec questions inline), stats
- `/teacher/statistics` — graphiques inscriptions + progression · détail par cours

### Student (`/student/*`)
- `/student/dashboard` — 3 KPI + cours inscrits + catalogue
- `/student/courses` — catalogue filtrable + autocomplétion
- `/student/courses/{id}` — fiche cours + curriculum + bouton inscription
- `/student/lessons/{id}` — lecteur de leçon + TOC sidebar + navigation prev/next
- `/student/enrollments` — mes cours avec barres de progression
- `/student/progress` — graphiques activité + statut par cours
- `/student/quizzes` — passer un quiz · historique · résultats détaillés
- `/student/certificates` — galerie certificats + téléchargement PDF

---

## État du projet

### ✅ Terminé
- Architecture complète Admin / Teacher / Student
- CRUD cours complet avec workflow de validation
- Système de progression par leçon
- Quiz (QCM, Vrai/Faux, réponse courte) avec scoring
- Certificats PDF auto-générés
- Notifications email + base de données
- Dark mode complet sur toutes les pages
- Design system Tailwind unifié (cards, badges, tables, forms, modals)
- Charts.js avec adaptation dark mode automatique
- Upload vidéo jusqu'à 512 Mo (php.ini configuré)
- Vérification publique de certificats via UUID

### 🔧 Points d'amélioration possibles
- Paiement en ligne (Stripe / CinetPay pour FCFA)
- Chat en temps réel enseignant/étudiant (Laravel Echo + Pusher)
- Application mobile (API REST + Flutter/React Native)
- Sous-titres automatiques sur les vidéos
- CDN pour les fichiers média (AWS S3 / Cloudflare R2)
- Tests automatisés (PHPUnit, Pest)

---

## Lancement rapide

```bash
# 1. Installer les dépendances
composer install && npm install

# 2. Configuration
cp .env.example .env
php artisan key:generate

# 3. Base de données
php artisan migrate --seed

# 4. Build assets
npm run build

# 5. Lien storage
php artisan storage:link

# 6. Démarrer
php artisan serve
# → http://127.0.0.1:8000
```

**Comptes de test après seed :**
| Rôle | Email | Mot de passe |
|---|---|---|
| Admin | admin@edutech.com | password |
| Enseignant | teacher@edutech.com | password |
| Étudiant | student@edutech.com | password |

---

## Structure des fichiers importants

```
edutech/
├── app/
│   ├── Http/Controllers/Admin|Teacher|Student/
│   ├── Models/                    → 11 modèles Eloquent
│   ├── Services/                  → CertificateService, FileUploadService
│   └── Jobs/GenerateCertificatePdfJob.php
├── resources/
│   ├── css/app.css                → Design system complet
│   ├── js/app.js                  → Alpine.js + UX helpers
│   └── views/
│       ├── layouts/               → app.blade.php, navigation.blade.php
│       ├── components/            → Composants Blade réutilisables
│       ├── admin/ teacher/ student/
│       └── profile/
├── CONCEPTION.md                  → Architecture technique détaillée
├── PROJET.md                      → Ce fichier
└── CLAUDE.md                      → Instructions pour l'assistant IA
```
