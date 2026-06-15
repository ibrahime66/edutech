# 📚 GUIDE COMPLET DE DÉVELOPPEMENT - EduTech Platform

> **Plateforme d'apprentissage en ligne pour l'Afrique**  
> Guide technique complet pour le développement avec Laravel 13 + MySQL 8.4  
> Version: 2.0 | TechNova Solutions

---

## 📋 Table des Matières

1. [Vue d'ensemble du Projet](#vue-densemble-du-projet)
2. [Setup & Installation](#setup--installation)
3. [Modules Fonctionnels](#modules-fonctionnels)
4. [Guide de Développement](#guide-de-développement)
5. [Base de Données](#base-de-données)
6. [APIs & Endpoints](#apis--endpoints)
7. [Frontend & UI/UX](#frontend--uiux)
8. [Tests](#tests)
9. [Déploiement](#déploiement)
10. [Bonnes Pratiques](#bonnes-pratiques)

---

## 🎯 Vue d'ensemble du Projet

### Contexte

EduTech est une plateforme web d'apprentissage en ligne (LMS) développée pour répondre aux besoins éducatifs spécifiques des étudiants africains. Elle vise à :

- **Démocratiser l'accès** à une éducation de qualité via internet
- **Optimiser pour mobile** (50% d'utilisation smartphones en Afrique)
- **Adapter le contenu** aux curricula africains
- **Garantir la performance** sur connexions 3G/4G limitées

### Objectifs Techniques

| Objectif | Mesure de Succès |
|----------|------------------|
| **Performance** | Temps de chargement < 3s en 3G |
| **Sécurité** | Conformité OWASP Top 10 |
| **Disponibilité** | Uptime > 99.5% |
| **Accessibilité** | Score WCAG 2.1 niveau AA |
| **Scalabilité** | Support 10,000+ utilisateurs simultanés |

### Architecture Globale

```
┌─────────────────────────────────────────────────────────┐
│                    EDUTECH PLATFORM                      │
├─────────────────────────────────────────────────────────┤
│                                                           │
│  ┌───────────────┐   ┌───────────────┐   ┌───────────┐ │
│  │   ÉTUDIANT    │   │  ENSEIGNANT   │   │   ADMIN   │ │
│  │               │   │               │   │           │ │
│  │ • Cours       │   │ • Créer cours │   │ • Users   │ │
│  │ • Quiz        │   │ • Quiz        │   │ • Valider │ │
│  │ • Progression │   │ • Statistiques│   │ • Reports │ │
│  │ • Certificats │   │ • Étudiants   │   │ • Config  │ │
│  └───────────────┘   └───────────────┘   └───────────┘ │
│         │                    │                   │       │
│         └────────────────────┼───────────────────┘       │
│                              │                           │
│                   ┌──────────▼──────────┐                │
│                   │   LARAVEL MVC       │                │
│                   │   + BLADE + API     │                │
│                   └──────────┬──────────┘                │
│                              │                           │
│         ┌────────────────────┼────────────────────┐      │
│         │                    │                    │      │
│   ┌─────▼─────┐      ┌──────▼──────┐      ┌─────▼────┐ │
│   │  MySQL    │      │   Redis     │      │  Storage │ │
│   │  8.0      │      │   Cache     │      │  Files   │ │
│   └───────────┘      └─────────────┘      └──────────┘ │
└─────────────────────────────────────────────────────────┘
```

---

## 🚀 Setup & Installation

### Prérequis

```bash
# Versions requises
PHP >= 8.4
Composer >= 2.7
Node.js >= 20.x
MySQL >= 8.4
Redis >= 7.2
Nginx >= 1.26 (production)
```

### Installation Locale

```bash
# 1. Cloner le repository
git clone https://github.com/TechNova/edutech.git
cd edutech

# 2. Installer les dépendances PHP
composer install

# 3. Installer les dépendances JavaScript
npm install

# 4. Copier et configurer .env
cp .env.example .env
php artisan key:generate

# 5. Configurer la base de données
# Éditer .env avec vos credentials MySQL
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=edutech
DB_USERNAME=root
DB_PASSWORD=secret

# 6. Créer la base de données
mysql -u root -p
CREATE DATABASE edutech CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;

# 7. Exécuter les migrations
php artisan migrate

# 8. Seeder les données de test
php artisan db:seed

# 9. Créer le lien symbolique storage
php artisan storage:link

# 10. Compiler les assets
npm run dev

# 11. Démarrer le serveur de développement
php artisan serve

# 12. Démarrer le queue worker (nouveau terminal)
php artisan queue:work

# Accès: http://localhost:8000
```

### Installation avec Docker

```bash
# 1. Build et démarrer les containers
docker-compose up -d

# 2. Installer les dépendances
docker-compose exec app composer install
docker-compose exec app npm install

# 3. Configuration
docker-compose exec app cp .env.example .env
docker-compose exec app php artisan key:generate

# 4. Migrations
docker-compose exec app php artisan migrate --seed

# 5. Storage link
docker-compose exec app php artisan storage:link

# Accès: http://localhost:8000
# Mailhog: http://localhost:8025
```

### Packages Laravel Requis

```bash
# Authentification & Autorisation
composer require laravel/sanctum
composer require laravel/socialite
composer require spatie/laravel-permission

# Génération PDF
composer require barryvdh/laravel-dompdf

# Monitoring & Debug
composer require laravel/telescope
composer require sentry/sentry-laravel

# Queue Management
composer require laravel/horizon

# Testing
composer require --dev laravel/pint
composer require --dev phpunit/phpunit
composer require --dev mockery/mockery
```

### Configuration Initiale

```php
<?php
// .env Configuration Essentielle

APP_NAME=EduTech
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=edutech
DB_USERNAME=root
DB_PASSWORD=secret

CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS=noreply@edutech.com
MAIL_FROM_NAME="${APP_NAME}"

# OAuth (Google & Facebook)
GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-secret
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"

FACEBOOK_CLIENT_ID=your-facebook-app-id
FACEBOOK_CLIENT_SECRET=your-facebook-secret
FACEBOOK_REDIRECT_URI="${APP_URL}/auth/facebook/callback"

# Sentry (Production)
SENTRY_LARAVEL_DSN=your-sentry-dsn

# Filesystem
FILESYSTEM_DISK=local
```

---

## 📦 Modules Fonctionnels

### 1. Module Authentification & Gestion des Sessions

#### Fonctionnalités

- ✅ Inscription avec validation email
- ✅ Connexion classique (email/password)
- ✅ Connexion OAuth (Google, Facebook)
- ✅ Récupération de mot de passe
- ✅ Vérification d'email obligatoire
- ✅ Session sécurisée (120 min timeout)
- ✅ Rate limiting (5 tentatives/minute)

#### Implémentation

```php
<?php
// app/Http/Controllers/Auth/RegisterController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Events\Registered;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }
    
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'country' => ['nullable', 'string', 'max:100'],
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'country' => $request->country,
            'role' => 'student', // Par défaut
        ]);
        
        event(new Registered($user));
        
        auth()->login($user);
        
        return redirect()->route('verification.notice')
            ->with('success', 'Inscription réussie ! Veuillez vérifier votre email.');
    }
}
```

```php
<?php
// app/Http/Controllers/Auth/LoginController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }
    
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        
        // Rate limiting
        $key = 'login-attempts:' . $request->ip();
        
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            
            throw ValidationException::withMessages([
                'email' => ["Trop de tentatives. Réessayez dans {$seconds} secondes."],
            ]);
        }
        
        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');
        
        if (Auth::attempt($credentials, $remember)) {
            RateLimiter::clear($key);
            
            $request->session()->regenerate();
            
            // Mise à jour last_login_at
            auth()->user()->update(['last_login_at' => now()]);
            
            // Redirection selon le rôle
            return $this->redirectBasedOnRole();
        }
        
        RateLimiter::hit($key, 60); // 60 secondes
        
        throw ValidationException::withMessages([
            'email' => ['Les identifiants sont incorrects.'],
        ]);
    }
    
    protected function redirectBasedOnRole()
    {
        $role = auth()->user()->role;
        
        return match($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'teacher' => redirect()->route('teacher.dashboard'),
            default => redirect()->route('student.dashboard'),
        };
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')->with('success', 'Déconnexion réussie');
    }
}
```

```php
<?php
// app/Http/Controllers/Auth/SocialiteController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SocialiteController extends Controller
{
    public function redirectToProvider(string $provider)
    {
        // Vérifier que le provider est autorisé
        if (!in_array($provider, ['google', 'facebook'])) {
            abort(404);
        }
        
        return Socialite::driver($provider)->redirect();
    }
    
    public function handleProviderCallback(string $provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Erreur lors de la connexion avec ' . ucfirst($provider));
        }
        
        // Rechercher ou créer l'utilisateur
        $user = User::firstOrCreate(
            ['email' => $socialUser->getEmail()],
            [
                'name' => $socialUser->getName(),
                'avatar' => $socialUser->getAvatar(),
                'email_verified_at' => now(),
                'password' => Hash::make(Str::random(32)), // Mot de passe aléatoire
                'role' => 'student',
            ]
        );
        
        Auth::login($user, true);
        
        return redirect()->route('student.dashboard')
            ->with('success', 'Connexion réussie !');
    }
}
```

#### Routes

```php
<?php
// routes/auth.php

use App\Http\Controllers\Auth\{
    RegisterController,
    LoginController,
    SocialiteController,
    ResetPasswordController
};

Route::middleware('guest')->group(function () {
    // Inscription
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    
    // Connexion
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    
    // OAuth
    Route::get('/auth/{provider}/redirect', [SocialiteController::class, 'redirectToProvider'])
        ->name('auth.provider.redirect');
    Route::get('/auth/{provider}/callback', [SocialiteController::class, 'handleProviderCallback'])
        ->name('auth.provider.callback');
    
    // Mot de passe oublié
    Route::get('/forgot-password', [ResetPasswordController::class, 'showLinkRequestForm'])
        ->name('password.request');
    Route::post('/forgot-password', [ResetPasswordController::class, 'sendResetLinkEmail'])
        ->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])
        ->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])
        ->name('password.update');
});

Route::middleware('auth')->group(function () {
    // Déconnexion
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // Vérification email
    Route::get('/email/verify', [VerificationController::class, 'show'])
        ->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
        ->name('verification.verify');
});
```

---

### 2. Module Gestion des Utilisateurs

#### Fonctionnalités

- ✅ CRUD complet des utilisateurs (Admin)
- ✅ Gestion des rôles (student, teacher, admin)
- ✅ Modification de profil utilisateur
- ✅ Suspension/Activation de comptes
- ✅ Recherche et filtres avancés
- ✅ Audit log des actions critiques

#### Modèle User

```php
<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;
    
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'bio',
        'country',
        'notification_preferences',
        'last_login_at',
    ];
    
    protected $hidden = [
        'password',
        'remember_token',
    ];
    
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'notification_preferences' => 'array',
        'password' => 'hashed',
    ];
    
    // Relations
    public function courses()
    {
        return $this->hasMany(Course::class, 'teacher_id');
    }
    
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
    
    public function enrolledCourses()
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->withTimestamps()
            ->withPivot('completed_at', 'certificate_issued');
    }
    
    public function quizResults()
    {
        return $this->hasMany(QuizResult::class);
    }
    
    public function progressRecords()
    {
        return $this->hasMany(ProgressRecord::class);
    }
    
    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }
    
    // Scopes
    public function scopeRole($query, $role)
    {
        return $query->where('role', $role);
    }
    
    public function scopeVerified($query)
    {
        return $query->whereNotNull('email_verified_at');
    }
    
    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }
    
    // Helpers
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
    
    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }
    
    public function isStudent(): bool
    {
        return $this->role === 'student';
    }
    
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }
    
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && str_starts_with($this->avatar, 'http')) {
            return $this->avatar; // URL externe (OAuth)
        }
        
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        
        // Avatar par défaut
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name);
    }
}
```

#### Controller Admin

```php
<?php
// app/Http/Controllers/Admin/UserController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }
    
    public function index(Request $request)
    {
        $query = User::query();
        
        // Recherche
        if ($search = $request->input('search')) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        // Filtre par rôle
        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }
        
        // Filtre par statut
        if ($request->has('deleted')) {
            $query->onlyTrashed();
        }
        
        $users = $query->latest()->paginate(20);
        
        return view('admin.users.index', compact('users'));
    }
    
    public function show(User $user)
    {
        $user->load(['enrollments.course', 'courses', 'certificates']);
        
        return view('admin.users.show', compact('user'));
    }
    
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }
    
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:student,teacher,admin',
            'bio' => 'nullable|string|max:1000',
            'country' => 'nullable|string|max:100',
        ]);
        
        // Audit log si changement de rôle
        if ($user->role !== $validated['role']) {
            \Log::info('Role changed', [
                'user_id' => $user->id,
                'old_role' => $user->role,
                'new_role' => $validated['role'],
                'changed_by' => auth()->id(),
            ]);
        }
        
        $user->update($validated);
        
        return redirect()->route('admin.users.show', $user)
            ->with('success', 'Utilisateur mis à jour avec succès');
    }
    
    public function destroy(User $user)
    {
        // Empêcher l'auto-suppression
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte');
        }
        
        // Soft delete
        $user->delete();
        
        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur suspendu avec succès');
    }
    
    public function restore($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();
        
        return back()->with('success', 'Utilisateur réactivé avec succès');
    }
}
```

---

### 3. Module Gestion des Cours

#### Fonctionnalités

- ✅ Création de cours (Enseignant)
- ✅ Organisation en modules et leçons
- ✅ Support multi-format (vidéo, texte, PDF, lien)
- ✅ Workflow de publication (draft → review → published)
- ✅ Validation par l'administrateur
- ✅ Inscription des étudiants
- ✅ Catalogue avec recherche et filtres

#### Modèles

```php
<?php
// app/Models/Course.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable = [
        'title',
        'slug',
        'description',
        'teacher_id',
        'category_id',
        'level',
        'language',
        'status',
        'rejection_reason',
        'thumbnail',
        'price',
        'duration_hours',
        'published_at',
    ];
    
    protected $casts = [
        'published_at' => 'datetime',
        'price' => 'decimal:2',
    ];
    
    // Relations
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function modules()
    {
        return $this->hasMany(Module::class)->orderBy('order_index');
    }
    
    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }
    
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
    
    public function students()
    {
        return $this->belongsToMany(User::class, 'enrollments')
            ->withTimestamps();
    }
    
    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at');
    }
    
    public function scopePending($query)
    {
        return $query->where('status', 'under_review');
    }
    
    public function scopeByTeacher($query, $teacherId)
    {
        return $query->where('teacher_id', $teacherId);
    }
    
    // Helpers
    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            return asset('storage/' . $this->thumbnail);
        }
        return asset('images/course-placeholder.png');
    }
    
    public function getTotalLessonsAttribute(): int
    {
        return $this->modules()->withCount('lessons')->get()->sum('lessons_count');
    }
    
    public function canBePublished(): bool
    {
        return $this->modules()->count() > 0 
            && $this->modules()->withCount('lessons')->get()->sum('lessons_count') >= 2;
    }
}
```

```php
<?php
// app/Models/Module.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'order_index',
        'duration_minutes',
    ];
    
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    
    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('order_index');
    }
    
    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }
}
```

```php
<?php
// app/Models/Lesson.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'module_id',
        'title',
        'content_type',
        'content_url',
        'content_body',
        'duration_minutes',
        'order_index',
        'is_free',
    ];
    
    protected $casts = [
        'is_free' => 'boolean',
    ];
    
    public function module()
    {
        return $this->belongsTo(Module::class);
    }
    
    public function progressRecords()
    {
        return $this->hasMany(ProgressRecord::class);
    }
    
    public function getContentUrlFullAttribute(): ?string
    {
        if ($this->content_type === 'video' && $this->content_url) {
            if (str_starts_with($this->content_url, 'http')) {
                return $this->content_url; // URL externe
            }
            return asset('storage/' . $this->content_url);
        }
        
        if ($this->content_type === 'pdf' && $this->content_url) {
            return asset('storage/' . $this->content_url);
        }
        
        return $this->content_url;
    }
}
```

#### Controller Teacher - Création de Cours

```php
<?php
// app/Http/Controllers/Teacher/CourseController.php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Category;
use App\Http\Requests\CourseRequest;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:teacher']);
    }
    
    public function index()
    {
        $courses = Course::with('category', 'modules')
            ->where('teacher_id', auth()->id())
            ->withCount(['enrollments', 'modules'])
            ->latest()
            ->paginate(12);
        
        return view('teacher.courses.index', compact('courses'));
    }
    
    public function create()
    {
        $categories = Category::where('active', true)
            ->whereNull('parent_id')
            ->with('children')
            ->get();
        
        return view('teacher.courses.create', compact('categories'));
    }
    
    public function store(CourseRequest $request)
    {
        $data = $request->validated();
        $data['teacher_id'] = auth()->id();
        $data['slug'] = Str::slug($data['title']);
        $data['status'] = 'draft';
        
        // Upload thumbnail
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('courses/thumbnails', 'public');
            $data['thumbnail'] = $path;
        }
        
        $course = Course::create($data);
        
        return redirect()->route('teacher.courses.edit', $course)
            ->with('success', 'Cours créé avec succès. Ajoutez des modules et des leçons.');
    }
    
    public function edit(Course $course)
    {
        $this->authorize('update', $course);
        
        $course->load(['modules.lessons', 'category']);
        $categories = Category::where('active', true)->get();
        
        return view('teacher.courses.edit', compact('course', 'categories'));
    }
    
    public function update(CourseRequest $request, Course $course)
    {
        $this->authorize('update', $course);
        
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']);
        
        if ($request->hasFile('thumbnail')) {
            // Supprimer l'ancien thumbnail
            if ($course->thumbnail) {
                \Storage::disk('public')->delete($course->thumbnail);
            }
            
            $path = $request->file('thumbnail')->store('courses/thumbnails', 'public');
            $data['thumbnail'] = $path;
        }
        
        $course->update($data);
        
        return back()->with('success', 'Cours mis à jour avec succès');
    }
    
    public function submitForReview(Course $course)
    {
        $this->authorize('update', $course);
        
        if (!$course->canBePublished()) {
            return back()->with('error', 'Le cours doit avoir au moins 1 module et 2 leçons');
        }
        
        $course->update(['status' => 'under_review']);
        
        // Notifier l'admin
        \Notification::route('mail', config('mail.admin_email'))
            ->notify(new \App\Notifications\CourseSubmittedForReview($course));
        
        return back()->with('success', 'Cours soumis pour validation');
    }
}
```

---

### 4. Module Quiz & Évaluations

#### Fonctionnalités

- ✅ Création de quiz (3 types de questions)
- ✅ Configuration avancée (temps, tentatives, score minimal)
- ✅ Passation avec sauvegarde automatique
- ✅ Correction automatique
- ✅ Historique des tentatives
- ✅ Feedback détaillé

#### Modèles

```php
<?php
// app/Models/Quiz.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'course_id',
        'module_id',
        'title',
        'description',
        'passing_score',
        'time_limit_minutes',
        'max_attempts',
        'randomize',
        'show_correct_answers',
    ];
    
    protected $casts = [
        'randomize' => 'boolean',
        'show_correct_answers' => 'boolean',
    ];
    
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    
    public function module()
    {
        return $this->belongsTo(Module::class);
    }
    
    public function questions()
    {
        return $this->hasMany(Question::class)->orderBy('order_index');
    }
    
    public function results()
    {
        return $this->hasMany(QuizResult::class);
    }
    
    public function getTotalPointsAttribute(): int
    {
        return $this->questions()->sum('points');
    }
}
```

```php
<?php
// app/Models/Question.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'quiz_id',
        'question_text',
        'question_type',
        'options',
        'correct_answer',
        'explanation',
        'points',
        'order_index',
    ];
    
    protected $casts = [
        'options' => 'array',
    ];
    
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
}
```

#### Service de Scoring

```php
<?php
// app/Services/QuizScoringService.php

namespace App\Services;

use App\Models\Quiz;
use App\Models\QuizResult;
use App\Models\User;

class QuizScoringService
{
    public function calculateScore(Quiz $quiz, User $user, array $answers): array
    {
        $questions = $quiz->questions;
        $totalPoints = $questions->sum('points');
        $earnedPoints = 0;
        $detailedResults = [];
        
        foreach ($questions as $question) {
            $userAnswer = $answers[$question->id] ?? null;
            $isCorrect = $this->checkAnswer($question, $userAnswer);
            
            if ($isCorrect) {
                $earnedPoints += $question->points;
            }
            
            $detailedResults[] = [
                'question_id' => $question->id,
                'question_text' => $question->question_text,
                'user_answer' => $userAnswer,
                'correct_answer' => $question->correct_answer,
                'is_correct' => $isCorrect,
                'points_earned' => $isCorrect ? $question->points : 0,
                'points_possible' => $question->points,
                'explanation' => $question->explanation,
            ];
        }
        
        $score = $totalPoints > 0 ? ($earnedPoints / $totalPoints) * 100 : 0;
        $passed = $score >= $quiz->passing_score;
        
        return [
            'score' => round($score, 2),
            'passed' => $passed,
            'earned_points' => $earnedPoints,
            'total_points' => $totalPoints,
            'details' => $detailedResults,
        ];
    }
    
    private function checkAnswer($question, $userAnswer): bool
    {
        if ($userAnswer === null) {
            return false;
        }
        
        return match($question->question_type) {
            'multiple_choice', 'true_false' => $userAnswer === $question->correct_answer,
            'short_answer' => $this->compareTextAnswers($userAnswer, $question->correct_answer),
            default => false,
        };
    }
    
    private function compareTextAnswers(string $userAnswer, string $correctAnswer): bool
    {
        $user = strtolower(trim($userAnswer));
        $correct = strtolower(trim($correctAnswer));
        
        return $user === $correct;
    }
    
    public function saveResult(Quiz $quiz, User $user, array $scoreData): QuizResult
    {
        // Déterminer le numéro de tentative
        $attemptNumber = QuizResult::where('user_id', $user->id)
            ->where('quiz_id', $quiz->id)
            ->max('attempt_number') ?? 0;
        
        $attemptNumber++;
        
        return QuizResult::create([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
            'score' => $scoreData['score'],
            'passed' => $scoreData['passed'],
            'answers' => json_encode($scoreData['details']),
            'attempt_number' => $attemptNumber,
            'started_at' => now()->subMinutes($quiz->time_limit_minutes ?? 30),
            'submitted_at' => now(),
        ]);
    }
    
    public function canAttempt(Quiz $quiz, User $user): bool
    {
        $attempts = QuizResult::where('user_id', $user->id)
            ->where('quiz_id', $quiz->id)
            ->count();
        
        return $attempts < $quiz->max_attempts;
    }
    
    public function getRemainingAttempts(Quiz $quiz, User $user): int
    {
        $attempts = QuizResult::where('user_id', $user->id)
            ->where('quiz_id', $quiz->id)
            ->count();
        
        return max(0, $quiz->max_attempts - $attempts);
    }
}
```

#### Controller Quiz

```php
<?php
// app/Http/Controllers/Student/QuizController.php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Services\QuizScoringService;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function __construct(
        private QuizScoringService $scoringService
    ) {
        $this->middleware(['auth', 'verified']);
    }
    
    public function show(Quiz $quiz)
    {
        // Vérifier l'accès au cours
        $course = $quiz->course;
        if (!auth()->user()->enrolledCourses->contains($course)) {
            abort(403, 'Vous devez être inscrit au cours pour accéder à ce quiz');
        }
        
        // Vérifier les tentatives restantes
        if (!$this->scoringService->canAttempt($quiz, auth()->user())) {
            return redirect()->back()
                ->with('error', 'Vous avez épuisé vos tentatives pour ce quiz');
        }
        
        $remainingAttempts = $this->scoringService->getRemainingAttempts($quiz, auth()->user());
        
        // Charger les questions (randomisées si configuré)
        $questions = $quiz->randomize 
            ? $quiz->questions()->inRandomOrder()->get()
            : $quiz->questions;
        
        return view('student.quizzes.show', compact('quiz', 'questions', 'remainingAttempts'));
    }
    
    public function submit(Request $request, Quiz $quiz)
    {
        $answers = $request->input('answers', []);
        
        // Calculer le score
        $scoreData = $this->scoringService->calculateScore($quiz, auth()->user(), $answers);
        
        // Sauvegarder le résultat
        $result = $this->scoringService->saveResult($quiz, auth()->user(), $scoreData);
        
        // Notification si réussite
        if ($result->passed) {
            auth()->user()->notify(new \App\Notifications\QuizPassed($quiz, $result));
        }
        
        return redirect()->route('student.quiz.result', $result)
            ->with('success', 'Quiz soumis avec succès');
    }
    
    public function result(QuizResult $result)
    {
        $this->authorize('view', $result);
        
        $result->load('quiz.questions');
        $answers = json_decode($result->answers, true);
        
        return view('student.quizzes.result', compact('result', 'answers'));
    }
    
    public function autosave(Request $request, Quiz $quiz)
    {
        // Sauvegarder les réponses en cours dans la session
        session()->put('quiz_' . $quiz->id . '_answers', $request->input('answers'));
        
        return response()->json(['success' => true]);
    }
}
```

---

### 5. Module Suivi de Progression

#### Fonctionnalités

- ✅ Tracking automatique de la progression
- ✅ Calcul du pourcentage de complétion
- ✅ Reprise là où on s'est arrêté
- ✅ Statistiques détaillées (enseignant & admin)
- ✅ Tableau de bord personnalisé

#### Modèle

```php
<?php
// app/Models/ProgressRecord.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgressRecord extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'lesson_id',
        'completed',
        'completion_percentage',
        'watch_duration_seconds',
        'last_accessed_at',
    ];
    
    protected $casts = [
        'completed' => 'boolean',
        'last_accessed_at' => 'datetime',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
```

#### Service de Progression

```php
<?php
// app/Services/ProgressService.php

namespace App\Services;

use App\Models\{User, Course, Lesson, ProgressRecord, Enrollment};
use Illuminate\Support\Facades\DB;

class ProgressService
{
    /**
     * Met à jour la progression d'une leçon
     */
    public function updateLessonProgress(
        User $user,
        Lesson $lesson,
        int $percentage,
        int $watchDuration = 0
    ): ProgressRecord {
        $completed = $percentage >= 90; // 90% = complété
        
        return ProgressRecord::updateOrCreate(
            [
                'user_id' => $user->id,
                'lesson_id' => $lesson->id,
            ],
            [
                'completed' => $completed,
                'completion_percentage' => $percentage,
                'watch_duration_seconds' => $watchDuration,
                'last_accessed_at' => now(),
            ]
        );
    }
    
    /**
     * Calcule la progression globale dans un cours
     */
    public function calculateCourseProgress(User $user, Course $course): float
    {
        $totalLessons = $course->modules()
            ->with('lessons')
            ->get()
            ->pluck('lessons')
            ->flatten()
            ->count();
        
        if ($totalLessons === 0) {
            return 0;
        }
        
        $completedLessons = ProgressRecord::where('user_id', $user->id)
            ->whereIn('lesson_id', function($query) use ($course) {
                $query->select('lessons.id')
                    ->from('lessons')
                    ->join('modules', 'lessons.module_id', '=', 'modules.id')
                    ->where('modules.course_id', $course->id);
            })
            ->where('completed', true)
            ->count();
        
        return round(($completedLessons / $totalLessons) * 100, 2);
    }
    
    /**
     * Récupère la dernière leçon consultée
     */
    public function getLastAccessedLesson(User $user, Course $course): ?Lesson
    {
        $progress = ProgressRecord::where('user_id', $user->id)
            ->whereIn('lesson_id', function($query) use ($course) {
                $query->select('lessons.id')
                    ->from('lessons')
                    ->join('modules', 'lessons.module_id', '=', 'modules.id')
                    ->where('modules.course_id', $course->id);
            })
            ->latest('last_accessed_at')
            ->first();
        
        return $progress?->lesson;
    }
    
    /**
     * Vérifie l'éligibilité au certificat
     */
    public function isEligibleForCertificate(User $user, Course $course): bool
    {
        // 100% des leçons complétées
        $progress = $this->calculateCourseProgress($user, $course);
        if ($progress < 100) {
            return false;
        }
        
        // Tous les quiz obligatoires passés
        $quizzes = $course->quizzes()->get();
        foreach ($quizzes as $quiz) {
            $passed = QuizResult::where('user_id', $user->id)
                ->where('quiz_id', $quiz->id)
                ->where('passed', true)
                ->exists();
            
            if (!$passed) {
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * Obtient les statistiques d'un étudiant pour un cours
     */
    public function getStudentStats(User $user, Course $course): array
    {
        $progress = $this->calculateCourseProgress($user, $course);
        
        $quizResults = QuizResult::where('user_id', $user->id)
            ->whereIn('quiz_id', $course->quizzes()->pluck('id'))
            ->get();
        
        $avgQuizScore = $quizResults->avg('score') ?? 0;
        $passedQuizzes = $quizResults->where('passed', true)->count();
        $totalQuizzes = $course->quizzes()->count();
        
        $totalTimeSpent = ProgressRecord::where('user_id', $user->id)
            ->whereIn('lesson_id', function($query) use ($course) {
                $query->select('lessons.id')
                    ->from('lessons')
                    ->join('modules', 'lessons.module_id', '=', 'modules.id')
                    ->where('modules.course_id', $course->id);
            })
            ->sum('watch_duration_seconds');
        
        return [
            'progress_percentage' => $progress,
            'avg_quiz_score' => round($avgQuizScore, 2),
            'passed_quizzes' => $passedQuizzes,
            'total_quizzes' => $totalQuizzes,
            'total_time_spent' => $totalTimeSpent,
            'total_time_spent_formatted' => $this->formatDuration($totalTimeSpent),
            'eligible_for_certificate' => $this->isEligibleForCertificate($user, $course),
        ];
    }
    
    private function formatDuration(int $seconds): string
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        
        if ($hours > 0) {
            return "{$hours}h {$minutes}min";
        }
        
        return "{$minutes} minutes";
    }
}
```

---

### 6. Module Certificats

#### Fonctionnalités

- ✅ Génération automatique PDF
- ✅ UUID unique de vérification
- ✅ Vérification publique
- ✅ Téléchargement sécurisé

#### Service de Génération

```php
<?php
// app/Services/CertificateService.php

namespace App\Services;

use App\Models\{User, Course, Certificate};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class CertificateService
{
    public function __construct(
        private ProgressService $progressService
    ) {}
    
    /**
     * Génère un certificat pour un étudiant
     */
    public function generate(User $user, Course $course): ?Certificate
    {
        // Vérifier l'éligibilité
        if (!$this->progressService->isEligibleForCertificate($user, $course)) {
            return null;
        }
        
        // Vérifier si un certificat existe déjà
        $existing = Certificate::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();
        
        if ($existing) {
            return $existing;
        }
        
        // Calculer le score moyen
        $avgScore = \App\Models\QuizResult::where('user_id', $user->id)
            ->whereIn('quiz_id', $course->quizzes()->pluck('id'))
            ->where('passed', true)
            ->avg('score');
        
        // Générer UUID
        $uuid = Str::uuid();
        
        // Créer le certificat
        $certificate = Certificate::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'uuid' => $uuid,
            'score_obtained' => round($avgScore, 2),
            'pdf_path' => '', // Sera mis à jour après génération PDF
            'issued_at' => now(),
        ]);
        
        // Générer le PDF
        $pdfPath = $this->generatePDF($certificate);
        $certificate->update(['pdf_path' => $pdfPath]);
        
        // Mettre à jour l'enrollment
        \App\Models\Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->update([
                'completed_at' => now(),
                'certificate_issued' => true,
                'certificate_uuid' => $uuid,
            ]);
        
        // Notifier l'étudiant
        $user->notify(new \App\Notifications\CertificateGenerated($certificate));
        
        return $certificate;
    }
    
    /**
     * Génère le PDF du certificat
     */
    private function generatePDF(Certificate $certificate): string
    {
        $data = [
            'certificate' => $certificate,
            'student' => $certificate->user,
            'course' => $certificate->course,
            'teacher' => $certificate->course->teacher,
            'issue_date' => $certificate->issued_at->format('d F Y'),
        ];
        
        $pdf = Pdf::loadView('certificates.template', $data)
            ->setPaper('a4', 'landscape')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
            ]);
        
        $filename = 'certificate-' . $certificate->uuid . '.pdf';
        $path = 'certificates/' . $filename;
        
        \Storage::disk('public')->put($path, $pdf->output());
        
        return $path;
    }
    
    /**
     * Vérifie un certificat par UUID
     */
    public function verify(string $uuid): ?Certificate
    {
        return Certificate::with(['user', 'course'])
            ->where('uuid', $uuid)
            ->first();
    }
}
```

#### Template PDF

```blade
{{-- resources/views/certificates/template.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificat de Complétion</title>
    <style>
        @page {
            margin: 0;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .certificate {
            width: 100%;
            height: 100vh;
            padding: 60px;
            box-sizing: border-box;
            text-align: center;
            color: white;
        }
        .logo {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 40px;
        }
        .title {
            font-size: 42px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 4px;
            margin-bottom: 30px;
        }
        .subtitle {
            font-size: 20px;
            margin-bottom: 50px;
        }
        .student-name {
            font-size: 48px;
            font-weight: bold;
            margin: 30px 0;
            padding: 20px 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }
        .course-info {
            font-size: 24px;
            margin: 30px 0;
            line-height: 1.8;
        }
        .footer {
            position: absolute;
            bottom: 40px;
            left: 60px;
            right: 60px;
            display: flex;
            justify-content: space-between;
            font-size: 14px;
        }
        .signature {
            text-align: center;
        }
        .signature-line {
            width: 200px;
            border-top: 2px solid white;
            margin: 10px auto;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="logo">🎓 EduTech</div>
        
        <div class="title">Certificat de Complétion</div>
        
        <div class="subtitle">
            Ceci certifie que
        </div>
        
        <div class="student-name">
            {{ $student->name }}
        </div>
        
        <div class="course-info">
            a complété avec succès le cours<br>
            <strong>{{ $course->title }}</strong><br>
            dispensé par {{ $teacher->name }}<br>
            avec un score de <strong>{{ number_format($certificate->score_obtained, 1) }}%</strong>
        </div>
        
        <div class="footer">
            <div>
                <strong>Date de délivrance</strong><br>
                {{ $issue_date }}
            </div>
            
            <div class="signature">
                <div class="signature-line"></div>
                {{ $teacher->name }}<br>
                <small>Enseignant</small>
            </div>
            
            <div style="text-align: right;">
                <strong>ID de vérification</strong><br>
                <small>{{ $certificate->uuid }}</small><br>
                <small>Vérifier sur: edutech.com/verify</small>
            </div>
        </div>
    </div>
</body>
</html>
```

---

## 🎨 Frontend & UI/UX

### Layout Principal

```blade
{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'EduTech - Plateforme d\'apprentissage')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gray-50 font-sans antialiased">
    <!-- Navbar -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center">
                        <span class="text-2xl font-bold text-primary-600">🎓 EduTech</span>
                    </a>
                </div>
                
                <!-- Navigation -->
                <div class="hidden sm:flex sm:items-center sm:space-x-8">
                    @auth
                        <a href="{{ route(auth()->user()->role . '.dashboard') }}" 
                           class="text-gray-700 hover:text-primary-600 px-3 py-2 text-sm font-medium">
                            Tableau de bord
                        </a>
                        
                        @if(auth()->user()->isStudent())
                            <a href="{{ route('student.courses.index') }}" 
                               class="text-gray-700 hover:text-primary-600 px-3 py-2 text-sm font-medium">
                                Mes Cours
                            </a>
                        @endif
                        
                        @if(auth()->user()->isTeacher())
                            <a href="{{ route('teacher.courses.index') }}" 
                               class="text-gray-700 hover:text-primary-600 px-3 py-2 text-sm font-medium">
                                Gérer mes cours
                            </a>
                        @endif
                        
                        <!-- User Dropdown -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="flex items-center space-x-2">
                                <img src="{{ auth()->user()->avatar_url }}" 
                                     alt="{{ auth()->user()->name }}"
                                     class="h-8 w-8 rounded-full">
                                <span class="text-sm font-medium">{{ auth()->user()->name }}</span>
                            </button>
                            
                            <div x-show="open" 
                                 @click.away="open = false"
                                 class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Mon profil
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-primary-600 px-3 py-2 text-sm font-medium">
                            Connexion
                        </a>
                        <a href="{{ route('register') }}" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-primary-700">
                            Inscription
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Flash Messages -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg" x-data="{ show: true }" x-show="show">
                {{ session('success') }}
                <button @click="show = false" class="float-right font-bold">&times;</button>
            </div>
        </div>
    @endif
    
    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg" x-data="{ show: true }" x-show="show">
                {{ session('error') }}
                <button @click="show = false" class="float-right font-bold">&times;</button>
            </div>
        </div>
    @endif
    
    <!-- Main Content -->
    <main class="py-8">
        @yield('content')
    </main>
    
    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">🎓 EduTech</h3>
                    <p class="text-gray-400">Démocratiser l'éducation en Afrique</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Liens rapides</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white">À propos</a></li>
                        <li><a href="#" class="hover:text-white">Cours</a></li>
                        <li><a href="#" class="hover:text-white">Devenir enseignant</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Support</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white">Aide</a></li>
                        <li><a href="#" class="hover:text-white">Contact</a></li>
                        <li><a href="#" class="hover:text-white">FAQ</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Légal</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white">CGU</a></li>
                        <li><a href="#" class="hover:text-white">Confidentialité</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} EduTech by TechNova Solutions. Tous droits réservés.</p>
            </div>
        </div>
    </footer>
    
    @stack('scripts')
</body>
</html>
```

---

## ✅ Tests

### Tests Unitaires

```php
<?php
// tests/Unit/ProgressServiceTest.php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\ProgressService;
use App\Models\{User, Course, Module, Lesson, ProgressRecord};
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProgressServiceTest extends TestCase
{
    use RefreshDatabase;
    
    protected ProgressService $service;
    
    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ProgressService();
    }
    
    /** @test */
    public function it_calculates_course_progress_correctly()
    {
        $user = User::factory()->create();
        $course = Course::factory()->create();
        $module = Module::factory()->create(['course_id' => $course->id]);
        
        // Créer 10 leçons
        $lessons = Lesson::factory(10)->create(['module_id' => $module->id]);
        
        // Compléter 5 leçons
        foreach ($lessons->take(5) as $lesson) {
            ProgressRecord::create([
                'user_id' => $user->id,
                'lesson_id' => $lesson->id,
                'completed' => true,
                'completion_percentage' => 100,
            ]);
        }
        
        $progress = $this->service->calculateCourseProgress($user, $course);
        
        $this->assertEquals(50.0, $progress);
    }
    
    /** @test */
    public function it_returns_zero_for_course_without_lessons()
    {
        $user = User::factory()->create();
        $course = Course::factory()->create();
        
        $progress = $this->service->calculateCourseProgress($user, $course);
        
        $this->assertEquals(0, $progress);
    }
}
```

---

## 🚀 Déploiement

### Commandes de Déploiement

```bash
# 1. Mettre le site en maintenance
php artisan down

# 2. Récupérer les derniers changements
git pull origin main

# 3. Installer les dépendances
composer install --no-dev --optimize-autoloader

# 4. Exécuter les migrations
php artisan migrate --force

# 5. Optimiser l'application
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 6. Compiler les assets
npm run build

# 7. Nettoyer les caches
php artisan cache:clear

# 8. Remettre le site en ligne
php artisan up
```

---

**Document maintenu par:** TechNova Solutions  
**Dernière mise à jour:** Décembre 2024  
**Version:** 1.0

Pour toute question technique, consulter l'équipe de développement.
