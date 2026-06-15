# CONCEPTION — EduTech Platform

## 1. Vue d'ensemble

EduTech est une plateforme d'apprentissage en ligne (LMS) développée avec **Laravel 11** et **Tailwind CSS 3**. Elle permet à des enseignants de créer et publier des cours, à des étudiants de s'y inscrire et progresser, et à des administrateurs de gérer l'ensemble de la plateforme.

---

## 2. Stack Technique

| Couche | Technologie |
|---|---|
| Backend | PHP 8.4 · Laravel 11 |
| Frontend | Blade · Tailwind CSS 3 · Alpine.js |
| Build | Vite 7 · Node.js |
| Base de données | MySQL |
| Auth | Laravel Breeze |
| Queue | Laravel Jobs (certificats PDF) |
| Stockage | Laravel Storage (local/public) |
| Dark Mode | Tailwind `darkMode: 'class'` + localStorage |

---

## 3. Architecture MVC

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/         → DashboardController, UserController, CategoryController, CourseReviewController
│   │   ├── Teacher/       → CourseController, LessonController, ModuleController, QuizController, StatisticsController
│   │   ├── Student/       → CourseController, EnrollmentController, LessonController, ProgressController, QuizController, CertificateController
│   │   └── Auth/          → Breeze controllers
│   ├── Middleware/        → CheckRole, SecurityHeaders
│   └── Requests/          → Validation (CourseRequest, UserRequest, RegisterRequest…)
├── Models/                → User, Course, Module, Lesson, Enrollment, ProgressRecord, Quiz, Question, QuizResult, Certificate, Category
├── Services/              → CertificateService, CoursePublishService, FileUploadService
├── Jobs/                  → GenerateCertificatePdfJob
├── Notifications/         → CourseApproved, CourseRejected, CourseSubmittedForReview, StudentEnrolled
└── Policies/              → CoursePolicy, QuizPolicy, CategoryPolicy, UserPolicy
```

---

## 4. Modèle de données

### Entités principales

```
users                   → id, name, email, password, role(admin|teacher|student), bio, country, avatar
categories              → id, name, slug, description, icon, parent_id, active, order_index
courses                 → id, title, description, teacher_id, category_id, level, language, price, thumbnail, status, duration_hours
modules                 → id, course_id, title, description, order_index, duration_minutes
lessons                 → id, module_id, title, content_type(video|text|pdf|link), content_url, content_body, duration_minutes, is_free, order_index
enrollments             → id, user_id, course_id, enrolled_at, completed_at, progress_percentage
progress_records        → id, user_id, lesson_id, completed, watch_duration_seconds, completed_at
quizzes                 → id, course_id, module_id, title, passing_score, time_limit_minutes, max_attempts, randomize, show_correct_answers
questions               → id, quiz_id, question_type(multiple_choice|true_false|short_answer), question_text, options(JSON), correct_answer, points, explanation
quiz_results            → id, quiz_id, user_id, score, passed, attempt_number, submitted_at, duration_formatted
certificates            → id, user_id, course_id, uuid, issued_at, score_obtained
```

### Relations clés

- `User` hasMany `Course` (en tant qu'enseignant)
- `Course` hasMany `Module` → hasMany `Lesson`
- `User` belongsToMany `Course` via `Enrollment`
- `User` hasMany `ProgressRecord` via `Lesson`
- `Course` hasMany `Quiz` → hasMany `Question`
- `User` hasMany `QuizResult`
- `User` hasMany `Certificate`

---

## 5. Rôles & Permissions

| Rôle | Accès |
|---|---|
| **Admin** | Gestion complète : utilisateurs, catégories, validation de cours, dashboard global |
| **Teacher** | CRUD cours, modules, leçons, quiz · Statistiques de ses cours |
| **Student** | Catalogue, inscription, progression, quiz, certificats |

Middleware `CheckRole` appliqué sur les routes groupées par rôle.  
Policies Laravel (`CoursePolicy`, `QuizPolicy`…) pour les actions granulaires.

---

## 6. Flux principaux

### Cycle de vie d'un cours
```
Enseignant crée → Brouillon (draft)
    → Ajoute modules + leçons
    → Soumet pour validation (under_review)
Admin examine → Approuve (published) ou Rejette (rejected)
    → Notification email envoyée à l'enseignant
Étudiant voit le cours dans le catalogue → S'inscrit
```

### Progression étudiant
```
Inscription → Accès aux leçons
Chaque leçon complétée → ProgressRecord créé
Toutes leçons complétées → Enrollment.completed_at rempli
Quiz réussi → score enregistré dans QuizResult
100% complété → CertificateService génère PDF via Job asynchrone
```

### Téléchargement certificat
```
GenerateCertificatePdfJob (queue)
    → Rend le template Blade (certificates/template.blade.php)
    → Génère PDF avec DomPDF
    → Stocke dans storage/app/certificates/
UUID unique → URL de vérification publique (/certificates/verify/{uuid})
```

---

## 7. Design System (UI)

### Palette
- Primaire : `indigo-600` (#4f46e5)
- Succès : `emerald-600` · Danger : `red-600` · Warning : `amber-600` · Info : `blue-600`
- Fond light : `#eef1f8` · Fond dark : `slate-950`
- Cards light : `white` · Cards dark : `slate-800`

### Composants CSS (`app.css`)
```
.card / .card-hover / .card-body / .card-header / .card-footer
.btn-primary / .btn-secondary / .btn-danger / .btn-ghost
.form-input / .form-select / .form-label / .form-error / .form-hint
.badge-success / .badge-warning / .badge-danger / .badge-info / .badge-primary / .badge-neutral / .badge-purple
.table / .table-container
.progress-bar / .progress-fill
.empty-state / .empty-state-icon
.nav-link / .nav-link-active
```

### Dark Mode
- Activé via classe `dark` sur `<html>`
- Persistance : `localStorage.getItem('theme')`
- Anti-FOUC : script inline dans `<head>` avant le premier rendu
- Toggle : `window.darkModeToggle()` (global)
- Charts (Chart.js) : reconstruits via `MutationObserver` sur `document.documentElement`

### Layouts
- `layouts/app.blade.php` — layout principal (@extends)
- `components/app-layout.blade.php` — layout composant (<x-app-layout>)
- `layouts/navigation.blade.php` — navbar sticky avec dark toggle, notifications, user dropdown
- `layouts/guest.blade.php` — pages auth (login, register)

---

## 8. Notifications

Notifications Laravel (base de données + email) :
- `CourseApproved` → enseignant notifié quand son cours est approuvé
- `CourseRejected` → enseignant notifié avec raison du rejet
- `CourseSubmittedForReview` → admin notifié quand un cours est soumis
- `StudentEnrolled` → enseignant notifié quand un étudiant s'inscrit

Cloche de notification dans la navbar (admin + teacher) avec badge compteur.

---

## 9. Sécurité

- `SecurityHeaders` middleware → CSP, X-Frame-Options, X-Content-Type-Options
- Policies Laravel sur toutes les actions sensibles
- Validation FormRequest sur tous les formulaires
- Upload fichiers : validation MIME + taille, stockage hors public
- Soft deletes sur `User` (suspension, pas suppression définitive)
- CSRF sur tous les formulaires POST/PUT/DELETE

---

## 10. Configuration requise

```bash
PHP >= 8.2 (testé sur 8.4)
Composer
Node.js + npm
MySQL 8+
# php.ini recommandé pour les vidéos :
upload_max_filesize = 512M
post_max_size = 512M
memory_limit = 256M
```

### Commandes de démarrage
```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
