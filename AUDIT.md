# Audit EduTech — Rapport d'améliorations
*Généré le 13 juin 2026*

---

## ✅ Corrections appliquées dans cette session

| # | Fichier | Problème | Statut |
|---|---------|----------|--------|
| 1 | `navigation.blade.php` | Double requête `unreadNotifications` à chaque chargement de page | **Corrigé** |
| 2 | `navigation.blade.php` | `Course::where('status','under_review')->count()` sur chaque page admin | **Corrigé** — mis en cache 60s |
| 3 | `VerifyEmailController.php` | Route `dashboard` inexistante → crash à la vérification email | **Corrigé** |
| 4 | `EmailVerificationNotificationController.php` | Même bug route `dashboard` | **Corrigé** |
| 5 | `Student/DashboardController.php` | N+1 : `$available_courses` sans eager loading `category`/`teacher` | **Corrigé** |
| 6 | `Student/DashboardController.php` | Pas de barre de progression sur les cours en cours | **Corrigé** |
| 7 | `student/dashboard.blade.php` | Bouton "Continuer" même pour les cours jamais commencés | **Corrigé** → "Commencer" / "Continuer" selon progression |
| 8 | `Teacher/QuizController.php` | Impossible d'ajouter un quiz à un cours en `draft`/`under_review` | **Corrigé** |
| 9 | `GenerateCertificatePdfJob.php` | Skip si `pdf_path` set mais fichier absent sur disque | **Corrigé** |
| 10 | `Student/LessonController.php` | Champ `content` → `content_body` (bug silencieux) | **Corrigé** |
| 11 | `Student/ProgressController.php` | Temps total = 0 si `watch_duration_seconds` vide (fallback `duration_minutes`) | **Corrigé** |
| 12 | `CertificateService.php` | PDF vide généré — `isRemoteEnabled: true` bloquait DomPDF | **Corrigé** |
| 13 | `certificates/template.blade.php` | Design peu professionnel | **Redesigné** — layout bicolonne moderne |

---

## 🔴 Bugs critiques restants (à traiter)

### 1. `MATCH...AGAINST` crash sur MySQL avec recherche courte
**Fichier :** `app/Http/Controllers/Student/CourseController.php` ~ligne 28
```php
->whereRaw('MATCH(title, description) AGAINST(? IN BOOLEAN MODE)', [$search . '*'])
```
**Problème :** MySQL exige un index FULLTEXT. Sans lui, erreur 500 sur toute recherche.
**Correction suggérée :**
```php
// Dans la migration : ajouter l'index
$table->fullText(['title', 'description']);

// Dans le contrôleur : fallback si FULLTEXT absent
if (strlen($search) >= 3) {
    $query->whereRaw('MATCH(title, description) AGAINST(? IN BOOLEAN MODE)', [$search . '*']);
} else {
    $query->where(fn($q) => $q->where('title', 'like', "%$search%")
                               ->orWhere('description', 'like', "%$search%"));
}
```

### 2. `DATE_FORMAT` crash SQLite (si utilisé en dev)
**Fichiers :** `Teacher/DashboardController.php` ligne ~72, `StatisticsController.php` ligne ~233
**Problème :** `DATE_FORMAT()` est MySQL-only.
**Correction suggérée :** Utiliser `DB::raw("strftime('%Y-%m', created_at)")` avec détection du driver, ou forcer MySQL en dev.

### 3. Admin : approve/reject sans vérification de statut → exception 500
**Fichier :** `app/Http/Controllers/Admin/CourseReviewController.php`
**Problème :** Accès direct à `/admin/courses/{id}/approve` sur un cours déjà publié → exception non gérée.
**Correction suggérée :**
```php
if ($course->status !== 'under_review') {
    return redirect()->route('admin.courses.index')
        ->with('error', 'Ce cours n\'est pas en attente de validation.');
}
```

---

## 🟡 Problèmes de performance restants

### 4. N+1 dans `StatisticsController::calculateAverageCompletion()`
**Fichier :** `app/Http/Controllers/Teacher/StatisticsController.php`
**Problème :** Pour chaque cours × chaque étudiant → une requête `ProgressRecord`. 10 cours × 50 étudiants = 500 requêtes.
**Correction suggérée :** Utiliser `ProgressService::getCoursesProgress()` déjà disponible, ou une seule requête groupée :
```php
$completions = ProgressRecord::whereIn('lesson_id', $allLessonIds)
    ->select('user_id', DB::raw('COUNT(*) as completed'))
    ->where('completed', true)
    ->groupBy('user_id')
    ->get()
    ->keyBy('user_id');
```

### 5. N+1 dans `EnrollmentController::index()`
**Fichier :** `app/Http/Controllers/Student/EnrollmentController.php` ~ligne 74
**Problème :** Subquery ProgressRecord par enrollment dans une boucle.
**Correction :** Même approche batch que celle appliquée dans `DashboardController`.

### 6. `Student/ProgressController` : pas de pagination
**Problème :** Tous les cours + modules + leçons chargés en mémoire. À 20+ cours, risque de timeout.
**Correction suggérée :** Ajouter `->paginate(10)` sur `enrolledCourses()`.

---

## 🟠 Fonctionnalités manquantes / partiellement implémentées

### 7. Quiz disponibles pendant la rédaction du cours
**Status :** ✅ Corrigé dans cette session (quiz autorisés sur draft/under_review)
**Reste à faire :** Vérifier que l'UI du formulaire de création de quiz affiche bien les cours en draft.

### 8. Bouton "Dépublier" un cours (teacher)
**Fichier :** `app/Services/CoursePublishService.php` — méthode `unpublish()` existe mais aucune route ni bouton.
**Correction suggérée :** Ajouter dans `routes/web.php` :
```php
Route::post('/courses/{course}/unpublish', [TeacherCourseController::class, 'unpublish'])->name('courses.unpublish');
```
Et dans le contrôleur :
```php
public function unpublish(Course $course) {
    $this->authorize('update', $course);
    $this->publishService->unpublish($course);
    return back()->with('success', 'Cours dépublié.');
}
```

### 9. Notifications pour les étudiants
**Problème :** Les étudiants n'ont pas de cloche de notifications. Ils ne sont pas notifiés si leur cours est supprimé/suspendu.
**Correction suggérée :** Étendre le bloc `@if(in_array(Auth::user()->role, ['admin', 'teacher']))` dans `navigation.blade.php` pour inclure les étudiants, et créer une notification `CourseUnavailable`.

### 10. `audit_logs` table vide
**Fichier :** `database/migrations/2026_06_08_100000_create_audit_logs_table.php`
**Problème :** La table existe mais rien n'y écrit. Seul `\Log::info(...)` est utilisé.
**Correction suggérée :** Créer un `AuditLog` model et écrire dedans dans `UserController::update()`, `CourseReviewController::approve/reject()`, etc.

---

## 🔐 Sécurité

### 11. Aucun Content-Security-Policy
**Fichier :** `app/Http/Middleware/SecurityHeaders.php`
**Problème :** Tous les autres headers OWASP sont présents sauf CSP. L'app utilise Alpine.js et Chart.js inline.
**Correction suggérée :**
```php
$response->headers->set('Content-Security-Policy',
    "default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data: https:; font-src 'self' data:;"
);
```

### 12. Chart.js chargé depuis CDN dans admin dashboard
**Fichier :** `resources/views/admin/dashboard.blade.php`
**Problème :** Dépendance externe, pas de SRI hash, contourne Vite.
**Correction :** Chart.js est déjà dans `node_modules`. Importer via Vite :
```js
// resources/js/app.js
import Chart from 'chart.js/auto';
window.Chart = Chart;
```

---

## ⚙️ Configuration

### 13. `.env.example` incohérent avec le code
| Variable | Valeur actuelle | Valeur recommandée |
|----------|----------------|-------------------|
| `DB_CONNECTION` | `sqlite` | `mysql` |
| `QUEUE_CONNECTION` | `database` | `redis` (prod) |
| `CACHE_STORE` | `database` | `redis` (prod) |
| `MAIL_MAILER` | `log` | `smtp` (prod) |

### 14. `spatie/laravel-permission` installé mais inutilisé
5 tables créées en base, package chargé à chaque boot. Soit l'utiliser (migrer `role` vers Spatie), soit le retirer :
```bash
composer remove spatie/laravel-permission
php artisan migrate:rollback # pour supprimer les tables Spatie
```

---

## 📋 Priorités suggérées

| Priorité | Action |
|----------|--------|
| 🔴 Immédiat | Ajouter l'index FULLTEXT pour la recherche (bug 500 en prod) |
| 🔴 Immédiat | Gérer le cas admin approve/reject sur cours non-pending (bug 500) |
| 🟡 Court terme | Corriger N+1 dans StatisticsController et EnrollmentController |
| 🟡 Court terme | Ajouter notifications pour les étudiants |
| 🟢 Moyen terme | Bouton "Dépublier" pour les enseignants |
| 🟢 Moyen terme | Content-Security-Policy header |
| 🟢 Long terme | Migrer vers Spatie ou retirer le package |
