<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{User, Course, Module, Lesson, Category};

class CompleteCourseSeeder extends Seeder
{
    public function run(): void
    {
        $teacher = User::where('role', 'teacher')->first();
        if (!$teacher) {
            $this->command->error('Aucun enseignant trouvé.');
            return;
        }

        $cats = Category::all()->keyBy('slug');
        $info = fn($slug) => $cats->get($slug)?->id ?? Category::first()->id;

        $this->command->info('Création de 10 cours réels...');

        // ═══════════════════════════════════════════════════
        // COURS 1 : HTML & CSS
        // ═══════════════════════════════════════════════════
        $c = Course::create([
            'title'          => 'HTML & CSS : Construire des sites web modernes',
            'slug'           => 'html-css-sites-web-modernes',
            'description'    => "Maîtrisez les fondations du développement web avec HTML5 et CSS3. Ce cours vous guide pas à pas, de la création de votre première page jusqu'au responsive design et aux animations CSS. À la fin, vous serez capable de construire des sites professionnels de zéro.",
            'teacher_id'     => $teacher->id,
            'category_id'    => $info('informatique'),
            'level'          => 'beginner',
            'language'       => 'Français',
            'status'         => 'published',
            'thumbnail'      => 'https://images.unsplash.com/photo-1621839673705-6617adf9e890?w=800&h=450&fit=crop',
            'price'          => 0,
            'duration_hours' => 10,
            'published_at'   => now()->subDays(20),
        ]);
        $m = Module::create(['course_id' => $c->id, 'title' => 'Les bases du HTML', 'description' => 'Structure, balises et sémantique HTML5', 'order_index' => 0, 'duration_minutes' => 120]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Introduction au HTML', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=qz0aGYrrlhU', 'duration_minutes' => 15, 'order_index' => 0, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Structure d\'une page HTML5', 'content_type' => 'text', 'content_body' => "# Structure d'une page HTML5\n\nToute page HTML commence par une structure de base :\n\n```html\n<!DOCTYPE html>\n<html lang=\"fr\">\n<head>\n    <meta charset=\"UTF-8\">\n    <title>Ma page</title>\n</head>\n<body>\n    <h1>Bonjour monde !</h1>\n    <p>Mon premier paragraphe.</p>\n</body>\n</html>\n```\n\n## Les balises essentielles\n- `<h1>` à `<h6>` : titres\n- `<p>` : paragraphe\n- `<a>` : lien hypertexte\n- `<img>` : image\n- `<ul>`, `<ol>`, `<li>` : listes", 'duration_minutes' => 20, 'order_index' => 1, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Balises sémantiques HTML5', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=kGW8Al_cga4', 'duration_minutes' => 18, 'order_index' => 2, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Formulaires HTML', 'content_type' => 'text', 'content_body' => "# Créer des formulaires HTML\n\nLes formulaires permettent de collecter des données utilisateur.\n\n```html\n<form action=\"/envoyer\" method=\"POST\">\n    <label for=\"nom\">Nom :</label>\n    <input type=\"text\" id=\"nom\" name=\"nom\" required>\n    \n    <label for=\"email\">Email :</label>\n    <input type=\"email\" id=\"email\" name=\"email\">\n    \n    <button type=\"submit\">Envoyer</button>\n</form>\n```\n\n## Types d'input\n- `text`, `email`, `password`, `number`, `checkbox`, `radio`, `file`", 'duration_minutes' => 25, 'order_index' => 3, 'is_free' => false]);

        $m2 = Module::create(['course_id' => $c->id, 'title' => 'CSS : Style et mise en page', 'description' => 'Sélecteurs, box model, Flexbox et Grid', 'order_index' => 1, 'duration_minutes' => 180]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Introduction au CSS', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=wRNinF7YQqQ', 'duration_minutes' => 20, 'order_index' => 0, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Le modèle de boîte (Box Model)', 'content_type' => 'text', 'content_body' => "# Le Box Model CSS\n\nChaque élément HTML est une boîte composée de :\n- **Content** : le contenu\n- **Padding** : espacement interne\n- **Border** : bordure\n- **Margin** : espacement externe\n\n```css\n.ma-boite {\n    width: 300px;\n    padding: 20px;\n    border: 2px solid #333;\n    margin: 10px auto;\n}\n```", 'duration_minutes' => 25, 'order_index' => 1, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Flexbox : mise en page flexible', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=fYq5PXgSsbE', 'duration_minutes' => 35, 'order_index' => 2, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'CSS Grid Layout', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=jV8B24rSN5o', 'duration_minutes' => 40, 'order_index' => 3, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Responsive Design avec Media Queries', 'content_type' => 'text', 'content_body' => "# Responsive Design\n\nAdaptez votre site à toutes les tailles d'écran :\n\n```css\n/* Mobile first */\n.conteneur { width: 100%; padding: 0 1rem; }\n\n/* Tablette (768px+) */\n@media (min-width: 768px) {\n    .conteneur { max-width: 750px; margin: 0 auto; }\n}\n\n/* Desktop (1024px+) */\n@media (min-width: 1024px) {\n    .conteneur { max-width: 1200px; }\n}\n```", 'duration_minutes' => 30, 'order_index' => 4, 'is_free' => false]);
        $this->command->info('✓ Cours 1 : HTML & CSS');

        // ═══════════════════════════════════════════════════
        // COURS 2 : JavaScript
        // ═══════════════════════════════════════════════════
        $c = Course::create([
            'title'          => 'JavaScript Fondamentaux : Du Débutant au Développeur',
            'slug'           => 'javascript-fondamentaux-debutant-developpeur',
            'description'    => "JavaScript est le langage de programmation du web. Ce cours complet couvre les variables, fonctions, objets, DOM, événements et les fondations de la programmation asynchrone. Vous apprendrez en construisant des projets concrets.",
            'teacher_id'     => $teacher->id,
            'category_id'    => $info('informatique'),
            'level'          => 'beginner',
            'language'       => 'Français',
            'status'         => 'published',
            'thumbnail'      => 'https://images.unsplash.com/photo-1579468118864-1b9ea3c0db4a?w=800&h=450&fit=crop',
            'price'          => 15000,
            'duration_hours' => 15,
            'published_at'   => now()->subDays(12),
        ]);
        $m = Module::create(['course_id' => $c->id, 'title' => 'Variables et types de données', 'description' => 'Les fondations du langage JavaScript', 'order_index' => 0, 'duration_minutes' => 150]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Introduction à JavaScript', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=PkZNo7MFNFg', 'duration_minutes' => 20, 'order_index' => 0, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Variables : var, let et const', 'content_type' => 'text', 'content_body' => "# Variables en JavaScript\n\n```javascript\n// var (ancienne méthode, à éviter)\nvar nom = 'Ibrahim';\n\n// let (variable modifiable)\nlet age = 25;\nage = 26; // OK\n\n// const (constante)\nconst PI = 3.14159;\n```\n\n## Types de données\n- **String** : 'texte'\n- **Number** : 42, 3.14\n- **Boolean** : true, false\n- **Array** : [1, 2, 3]\n- **Object** : { nom: 'Jean', age: 30 }", 'duration_minutes' => 30, 'order_index' => 1, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Conditions : if, else, switch', 'content_type' => 'text', 'content_body' => "# Les structures conditionnelles\n\n```javascript\nconst note = 85;\n\nif (note >= 90) {\n    console.log('Excellent !');\n} else if (note >= 75) {\n    console.log('Bien !');\n} else {\n    console.log('Passable');\n}\n\n// Opérateur ternaire\nconst resultat = note >= 60 ? 'Reussi' : 'Echoue';\n```", 'duration_minutes' => 25, 'order_index' => 2, 'is_free' => false]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Boucles : for, while, forEach', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=s9wW2PpJsmQ', 'duration_minutes' => 30, 'order_index' => 3, 'is_free' => false]);

        $m2 = Module::create(['course_id' => $c->id, 'title' => 'Fonctions et manipulation du DOM', 'description' => 'Programmation modulaire et interactions', 'order_index' => 1, 'duration_minutes' => 200]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Fonctions classiques et arrow functions', 'content_type' => 'text', 'content_body' => "# Fonctions en JavaScript\n\n```javascript\n// Fonction classique\nfunction calculerSomme(a, b) {\n    return a + b;\n}\n\n// Arrow function (ES6)\nconst multiplier = (a, b) => a * b;\n\nconsole.log(calculerSomme(5, 3));  // 8\nconsole.log(multiplier(4, 2));     // 8\n```\n\n## Fonctions de tableau\n- `.map()` : transformer\n- `.filter()` : filtrer\n- `.reduce()` : accumuler\n- `.forEach()` : itérer", 'duration_minutes' => 35, 'order_index' => 0, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Manipulation du DOM', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=0ik6X4DJKCc', 'duration_minutes' => 45, 'order_index' => 1, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Événements et interactions utilisateur', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=XF1_MlZ5l6M', 'duration_minutes' => 40, 'order_index' => 2, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Fetch API et requêtes HTTP', 'content_type' => 'text', 'content_body' => "# Fetch API\n\nFaire des requêtes HTTP en JavaScript :\n\n```javascript\n// GET\nfetch('https://api.example.com/cours')\n    .then(res => res.json())\n    .then(data => console.log(data))\n    .catch(err => console.error(err));\n\n// Avec async/await\nasync function getCours() {\n    try {\n        const res = await fetch('https://api.example.com/cours');\n        const data = await res.json();\n        return data;\n    } catch (error) {\n        console.error('Erreur:', error);\n    }\n}\n```", 'duration_minutes' => 30, 'order_index' => 3, 'is_free' => false]);
        $this->command->info('✓ Cours 2 : JavaScript');

        // ═══════════════════════════════════════════════════
        // COURS 3 : Développement Web avec Laravel
        // ═══════════════════════════════════════════════════
        $c = Course::create([
            'title'          => 'Développement Web Moderne avec Laravel 12',
            'slug'           => 'developpement-web-moderne-laravel-12',
            'description'    => "Apprenez à créer des applications web professionnelles avec Laravel 12. De la configuration initiale aux déploiements en production, ce cours couvre l'architecture MVC, Eloquent ORM, les APIs REST, l'authentification et bien plus.",
            'teacher_id'     => $teacher->id,
            'category_id'    => $info('informatique'),
            'level'          => 'intermediate',
            'language'       => 'Français',
            'status'         => 'published',
            'thumbnail'      => 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?w=800&h=450&fit=crop',
            'price'          => 25000,
            'duration_hours' => 20,
            'published_at'   => now()->subDays(10),
        ]);
        $m = Module::create(['course_id' => $c->id, 'title' => 'Introduction et installation', 'description' => 'Découvrir Laravel, son architecture et son installation', 'order_index' => 0, 'duration_minutes' => 90]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Qu\'est-ce que Laravel ?', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=ImtZ5yENzgE', 'duration_minutes' => 15, 'order_index' => 0, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Installation et configuration', 'content_type' => 'text', 'content_body' => "# Installation de Laravel\n\n## Prérequis\n- PHP 8.2+\n- Composer\n- MySQL 8.0+\n- Node.js 18+\n\n## Installation\n\n```bash\n# Créer un projet\ncomposer create-project laravel/laravel mon-projet\n\n# Entrer dans le dossier\ncd mon-projet\n\n# Copier le fichier d'environnement\ncp .env.example .env\n\n# Générer la clé\nphp artisan key:generate\n\n# Lancer les migrations\nphp artisan migrate\n\n# Démarrer le serveur\nphp artisan serve\n```", 'duration_minutes' => 25, 'order_index' => 1, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Architecture MVC expliquée', 'content_type' => 'text', 'content_body' => "# Architecture MVC dans Laravel\n\n## Modèle (Model)\nGère les données et la logique métier.\n```\napp/Models/User.php\n```\n\n## Vue (View)\nAffiche les données à l'utilisateur.\n```\nresources/views/users/index.blade.php\n```\n\n## Contrôleur (Controller)\nFait le lien entre Model et View.\n```\napp/Http/Controllers/UserController.php\n```\n\n## Flux d'une requête\n```\nBrowser → Route → Middleware → Controller → Model → View → Browser\n```", 'duration_minutes' => 20, 'order_index' => 2, 'is_free' => false]);

        $m2 = Module::create(['course_id' => $c->id, 'title' => 'Routing et Controllers', 'description' => 'Routes, middleware et controllers RESTful', 'order_index' => 1, 'duration_minutes' => 140]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Système de routing Laravel', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=MYyJ4PuL4pY', 'duration_minutes' => 30, 'order_index' => 0, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Créer un Controller RESTful', 'content_type' => 'text', 'content_body' => "# Controllers RESTful dans Laravel\n\n```bash\n# Créer un controller avec toutes les méthodes\nphp artisan make:controller CourseController --resource\n```\n\n## Les 7 méthodes RESTful\n| Méthode | URL | Action | Description |\n|---------|-----|--------|-------------|\n| GET | /courses | index | Liste tous les cours |\n| GET | /courses/create | create | Formulaire création |\n| POST | /courses | store | Sauvegarder |\n| GET | /courses/{id} | show | Afficher un cours |\n| GET | /courses/{id}/edit | edit | Formulaire édition |\n| PUT | /courses/{id} | update | Mettre à jour |\n| DELETE | /courses/{id} | destroy | Supprimer |", 'duration_minutes' => 35, 'order_index' => 1, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Middleware et authentification', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=MT-GJZIY_GE', 'duration_minutes' => 40, 'order_index' => 2, 'is_free' => false]);

        $m3 = Module::create(['course_id' => $c->id, 'title' => 'Eloquent ORM et Base de données', 'description' => 'Modèles, migrations, relations et requêtes', 'order_index' => 2, 'duration_minutes' => 180]);
        Lesson::create(['module_id' => $m3->id, 'title' => 'Migrations et schéma de BDD', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=KkQ-_SRMjCk', 'duration_minutes' => 30, 'order_index' => 0, 'is_free' => false]);
        Lesson::create(['module_id' => $m3->id, 'title' => 'Relations Eloquent', 'content_type' => 'text', 'content_body' => "# Relations Eloquent\n\n## Types de relations\n\n### hasMany (Un à plusieurs)\n```php\nclass Teacher extends Model {\n    public function courses() {\n        return \$this->hasMany(Course::class);\n    }\n}\n```\n\n### belongsTo (Appartient à)\n```php\nclass Course extends Model {\n    public function teacher() {\n        return \$this->belongsTo(User::class, 'teacher_id');\n    }\n}\n```\n\n### belongsToMany (Plusieurs à plusieurs)\n```php\nclass Student extends Model {\n    public function courses() {\n        return \$this->belongsToMany(Course::class, 'enrollments');\n    }\n}\n```\n\n## Eager Loading (N+1)\n```php\n// Mauvais (N+1 queries)\n\$courses = Course::all();\nforeach (\$courses as \$c) { echo \$c->teacher->name; }\n\n// Bon (2 queries)\n\$courses = Course::with('teacher')->get();\n```", 'duration_minutes' => 45, 'order_index' => 1, 'is_free' => false]);
        Lesson::create(['module_id' => $m3->id, 'title' => 'Seeders et Factories', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=FKNE3bRY9wc', 'duration_minutes' => 35, 'order_index' => 2, 'is_free' => false]);
        $this->command->info('✓ Cours 3 : Laravel');

        // ═══════════════════════════════════════════════════
        // COURS 4 : Data Science Python
        // ═══════════════════════════════════════════════════
        $c = Course::create([
            'title'          => 'Introduction à la Data Science avec Python',
            'slug'           => 'introduction-data-science-python',
            'description'    => "Découvrez l'univers de la Data Science avec Python. Apprenez Pandas, NumPy et Matplotlib pour analyser et visualiser des données réelles. Ce cours inclut des projets pratiques avec des datasets africains.",
            'teacher_id'     => $teacher->id,
            'category_id'    => $info('informatique'),
            'level'          => 'beginner',
            'language'       => 'Français',
            'status'         => 'published',
            'thumbnail'      => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&h=450&fit=crop',
            'price'          => 20000,
            'duration_hours' => 14,
            'published_at'   => now()->subDays(5),
        ]);
        $m = Module::create(['course_id' => $c->id, 'title' => 'Python pour la Data Science', 'description' => 'Bases de Python nécessaires pour la manipulation de données', 'order_index' => 0, 'duration_minutes' => 180]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Introduction à Python', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=rfscVS0vtbw', 'duration_minutes' => 25, 'order_index' => 0, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Listes, dictionnaires et boucles', 'content_type' => 'text', 'content_body' => "# Structures de données Python\n\n## Listes\n```python\nfruits = ['mangue', 'orange', 'papaye']\nfruits.append('ananas')\nprint(fruits[0])  # mangue\n\n# List comprehension\ncarres = [x**2 for x in range(10)]\n```\n\n## Dictionnaires\n```python\netudiant = {\n    'nom': 'Aminata',\n    'age': 22,\n    'pays': 'Sénégal'\n}\nprint(etudiant['nom'])  # Aminata\netudiant['note'] = 18   # Ajouter une clé\n```\n\n## Boucles\n```python\nfor fruit in fruits:\n    print(f'J\\'aime les {fruit}s')\n\n# Enumerate\nfor i, fruit in enumerate(fruits):\n    print(f'{i+1}. {fruit}')\n```", 'duration_minutes' => 35, 'order_index' => 1, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'NumPy : calculs numériques', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=QUT1VHiLmmI', 'duration_minutes' => 40, 'order_index' => 2, 'is_free' => false]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Pandas : manipulation de données', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=vmEHCJofslg', 'duration_minutes' => 50, 'order_index' => 3, 'is_free' => false]);

        $m2 = Module::create(['course_id' => $c->id, 'title' => 'Visualisation et analyse', 'description' => 'Créer des graphiques et analyser des datasets', 'order_index' => 1, 'duration_minutes' => 200]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Matplotlib : graphiques de base', 'content_type' => 'text', 'content_body' => "# Visualisation avec Matplotlib\n\n```python\nimport matplotlib.pyplot as plt\nimport numpy as np\n\n# Données\nmois = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai']\nventes = [4500, 5200, 4800, 6100, 5900]\n\n# Graphique en barres\nplt.figure(figsize=(10, 6))\nplt.bar(mois, ventes, color='steelblue')\nplt.title('Ventes mensuelles')\nplt.xlabel('Mois')\nplt.ylabel('Ventes (FCFA)')\nplt.grid(axis='y', alpha=0.3)\nplt.tight_layout()\nplt.show()\n\n# Graphique linéaire\nplt.plot(mois, ventes, marker='o', linewidth=2)\nplt.fill_between(mois, ventes, alpha=0.3)\n```", 'duration_minutes' => 45, 'order_index' => 0, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Projet : Analyse des données éducatives africaines', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=r-uOLxNrNk8', 'duration_minutes' => 60, 'order_index' => 1, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Machine Learning : introduction avec Scikit-learn', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=pqNCD_5r0IU', 'duration_minutes' => 55, 'order_index' => 2, 'is_free' => false]);
        $this->command->info('✓ Cours 4 : Data Science Python');

        // ═══════════════════════════════════════════════════
        // COURS 5 : Mathématiques Terminale
        // ═══════════════════════════════════════════════════
        $c = Course::create([
            'title'          => 'Mathématiques Terminale : Maîtriser l\'Analyse',
            'slug'           => 'mathematiques-terminale-maitriser-analyse',
            'description'    => "Préparez votre baccalauréat avec ce cours complet d'analyse : limites, dérivées, intégrales et suites. Des exercices corrigés à chaque leçon et des rappels de cours clairs pour une préparation optimale.",
            'teacher_id'     => $teacher->id,
            'category_id'    => $info('mathematiques'),
            'level'          => 'advanced',
            'language'       => 'Français',
            'status'         => 'published',
            'thumbnail'      => 'https://images.unsplash.com/photo-1596495578065-6e0763fa1178?w=800&h=450&fit=crop',
            'price'          => 10000,
            'duration_hours' => 18,
            'published_at'   => now()->subDays(8),
        ]);
        $m = Module::create(['course_id' => $c->id, 'title' => 'Limites et continuité', 'description' => 'Définition, calcul de limites, continuité des fonctions', 'order_index' => 0, 'duration_minutes' => 240]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Notion de limite d\'une fonction', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=riXcZT2ICjA', 'duration_minutes' => 30, 'order_index' => 0, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Calcul des limites — Méthodes', 'content_type' => 'text', 'content_body' => "# Calcul des limites\n\n## Règles fondamentales\n\nSi lim f(x) = l et lim g(x) = m :\n- lim [f + g] = l + m\n- lim [f × g] = l × m\n- lim [f/g] = l/m (si m ≠ 0)\n\n## Formes indéterminées\n- ∞ - ∞ → factoriser\n- ∞/∞ → diviser par terme dominant\n- 0/0 → simplifier\n\n## Exemple\nCalculer : lim(x→∞) de (2x² + 3x) / (x² - 1)\n\nSolution : diviser par x² → lim = 2", 'duration_minutes' => 40, 'order_index' => 1, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Continuité et théorème des valeurs intermédiaires', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=kfF40MiS7zA', 'duration_minutes' => 35, 'order_index' => 2, 'is_free' => false]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Exercices corrigés sur les limites', 'content_type' => 'text', 'content_body' => "# Exercices sur les limites\n\n## Exercice 1\nCalculer lim(x→2) de (x² - 4)/(x - 2)\n\n**Solution :**\n(x² - 4)/(x - 2) = (x+2)(x-2)/(x-2) = x + 2\nlim(x→2) = 2 + 2 = **4**\n\n## Exercice 2\nCalculer lim(x→∞) de (3x³ - 2x)/(x³ + 1)\n\n**Solution :**\nDiviser par x³ → lim = 3/1 = **3**\n\n## Exercice 3\nMontrer que f(x) = x³ - 3x + 1 s'annule sur [0, 1]", 'duration_minutes' => 50, 'order_index' => 3, 'is_free' => false]);

        $m2 = Module::create(['course_id' => $c->id, 'title' => 'Dérivation', 'description' => 'Définition, calcul de dérivées, applications', 'order_index' => 1, 'duration_minutes' => 280]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Définition et interprétation géométrique', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=9vKqVkMQHKk', 'duration_minutes' => 25, 'order_index' => 0, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Tableau de dérivées usuelles', 'content_type' => 'text', 'content_body' => "# Dérivées des fonctions usuelles\n\n| Fonction f(x) | Dérivée f'(x) |\n|---|---|\n| k (constante) | 0 |\n| x^n | n*x^(n-1) |\n| e^x | e^x |\n| ln(x) | 1/x |\n| sin(x) | cos(x) |\n| cos(x) | -sin(x) |\n| sqrt(x) | 1/(2*sqrt(x)) |\n\n## Règles\n- (f + g)' = f' + g'\n- (f × g)' = f'g + fg'\n- (f/g)' = (f'g - fg') / g²\n- (f∘g)' = g' × f'(g)", 'duration_minutes' => 30, 'order_index' => 1, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Étude de variations d\'une fonction', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=ANyVpMS3HL4', 'duration_minutes' => 45, 'order_index' => 2, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Exercices corrigés — Dérivation', 'content_type' => 'text', 'content_body' => "# Exercices de dérivation\n\n## Exercice 1\nSoit f(x) = 3x³ - 5x² + 2x - 1. Calculer f'(x).\n**Solution :** f'(x) = 9x² - 10x + 2\n\n## Exercice 2\nSoit g(x) = (2x + 1) × e^x. Calculer g'(x).\n**Solution :** g'(x) = 2e^x + (2x+1)e^x = (2x+3)e^x\n\n## Exercice 3\nÉtudier les variations de h(x) = x³ - 3x + 2\n\n**Solution :**\nh'(x) = 3x² - 3 = 3(x-1)(x+1)\n- h'(x) > 0 sur ]-∞,-1[ et ]1,+∞[\n- h'(x) < 0 sur ]-1,1[", 'duration_minutes' => 50, 'order_index' => 3, 'is_free' => false]);
        $this->command->info('✓ Cours 5 : Mathématiques Terminale');

        // ═══════════════════════════════════════════════════
        // COURS 6 : Anglais des Affaires
        // ═══════════════════════════════════════════════════
        $c = Course::create([
            'title'          => 'Anglais des Affaires : Communiquer avec Confiance',
            'slug'           => 'anglais-affaires-communiquer-confiance',
            'description'    => "Maîtrisez l'anglais professionnel pour réussir dans le monde des affaires international. Emails, réunions, présentations et négociations — avec des exercices pratiques adaptés au contexte africain.",
            'teacher_id'     => $teacher->id,
            'category_id'    => $info('langues'),
            'level'          => 'intermediate',
            'language'       => 'Français',
            'status'         => 'published',
            'thumbnail'      => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=800&h=450&fit=crop',
            'price'          => 12000,
            'duration_hours' => 12,
            'published_at'   => now()->subDays(6),
        ]);
        $m = Module::create(['course_id' => $c->id, 'title' => 'Emails professionnels', 'description' => 'Rédiger des emails efficaces en anglais', 'order_index' => 0, 'duration_minutes' => 180]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Structure d\'un email professionnel', 'content_type' => 'text', 'content_body' => "# Emails professionnels en anglais\n\n## Formules d'ouverture\n- Formel : Dear Mr./Ms. [Nom],\n- Semi-formel : Hello [Prénom],\n\n## Corps du message\n- I am writing to...\n- I would like to...\n- Could you please...\n\n## Formules de clôture\n- Formel : Yours sincerely\n- Semi-formel : Best regards / Kind regards\n\n## Exemple\n```\nDear Mr. Johnson,\n\nI am writing to inquire about the project deadline.\nCould you please confirm the delivery date?\n\nBest regards,\nAminata Diallo\n```", 'duration_minutes' => 30, 'order_index' => 0, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Vocabulaire business essentiel', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=WKFV5Ge45kM', 'duration_minutes' => 25, 'order_index' => 1, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Exercice : Répondre à un email client', 'content_type' => 'text', 'content_body' => "# Exercice pratique\n\n## Situation\nVous recevez :\n> We have not received the invoice for last month.\n> Please send it ASAP.\n\n## Exemple de réponse\n```\nDear Michael,\n\nThank you for your message. We sincerely apologize \nfor the delay.\n\nPlease find the invoice attached. Should you have \nany questions, please do not hesitate to contact us.\n\nKind regards,\nThe Finance Team\n```", 'duration_minutes' => 35, 'order_index' => 2, 'is_free' => false]);

        $m2 = Module::create(['course_id' => $c->id, 'title' => 'Réunions et présentations', 'description' => 'Mener et participer à des réunions en anglais', 'order_index' => 1, 'duration_minutes' => 210]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Phrases utiles pour les réunions', 'content_type' => 'text', 'content_body' => "# Expressions pour vos réunions\n\n## Ouvrir une réunion\n- Good morning everyone, let's get started.\n- The purpose of today's meeting is...\n- I'd like to introduce our agenda.\n\n## Transitions\n- Moving on to the next point...\n- Let me now turn to...\n- As you can see from this slide...\n\n## Prendre la parole\n- If I may add...\n- I'd like to comment on that.\n- Could I just say...\n\n## Clôturer\n- To summarize, the key points were...\n- The next steps are...\n- Thank you all for attending.", 'duration_minutes' => 25, 'order_index' => 0, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Conduire une présentation', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=fDYXW2j0YZQ', 'duration_minutes' => 35, 'order_index' => 1, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Simulation d\'entretien d\'embauche', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=1mHjMNZZvFo', 'duration_minutes' => 40, 'order_index' => 2, 'is_free' => false]);
        $this->command->info('✓ Cours 6 : Anglais Business');

        // ═══════════════════════════════════════════════════
        // COURS 7 : Physique-Chimie
        // ═══════════════════════════════════════════════════
        $c = Course::create([
            'title'          => 'Physique-Chimie Terminale : Les Fondamentaux',
            'slug'           => 'physique-chimie-terminale-fondamentaux',
            'description'    => "Préparez votre baccalauréat scientifique avec ce cours complet. Mécanique, ondes, thermodynamique et chimie organique — tous les chapitres clés avec des exercices corrigés pas à pas.",
            'teacher_id'     => $teacher->id,
            'category_id'    => $info('sciences'),
            'level'          => 'advanced',
            'language'       => 'Français',
            'status'         => 'published',
            'thumbnail'      => 'https://images.unsplash.com/photo-1532094349884-543559be03f5?w=800&h=450&fit=crop',
            'price'          => 8000,
            'duration_hours' => 20,
            'published_at'   => now()->subDays(14),
        ]);
        $m = Module::create(['course_id' => $c->id, 'title' => 'Lois de Newton', 'description' => 'Forces, mouvements et dynamique', 'order_index' => 0, 'duration_minutes' => 270]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Les trois lois de Newton', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=kKKM8Y-u7ds', 'duration_minutes' => 25, 'order_index' => 0, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Bilan des forces et applications', 'content_type' => 'text', 'content_body' => "# Les lois de Newton\n\n## 1ère loi (Inertie)\nSomme forces = 0 ↔ pas d'accélération\n\n## 2ème loi (Fondamentale)\n**F = m × a**\n- F en Newton (N)\n- m en kg\n- a en m/s²\n\n## 3ème loi (Action-Réaction)\nToute action entraîne une réaction égale et opposée.\n\n## Exemples\n\n**Voiture :** m = 1200 kg, a = 2,5 m/s²\nF = 1200 × 2,5 = **3000 N**\n\n**Chute libre :** a = g = 9,81 m/s²\nF = m × g (poids)", 'duration_minutes' => 35, 'order_index' => 1, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Mouvement de chute libre', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=E43-CfukEgs', 'duration_minutes' => 30, 'order_index' => 2, 'is_free' => false]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Exercices corrigés — Mécanique', 'content_type' => 'text', 'content_body' => "# Exercices de mécanique\n\n## Exercice 1 — Plan incliné\nObjet de 5 kg sur un plan incliné de 30°.\nComposante du poids parallèle au plan ?\n\n**Solution :**\nP = mg = 5 × 10 = 50 N\nP// = P × sin(30°) = 50 × 0,5 = **25 N**\n\n## Exercice 2 — Accélération\nBalle de tennis de 60 g, force = 12 N.\nAccélération ?\n\n**Solution :**\na = F/m = 12 / 0,06 = **200 m/s²**\n\n## Exercice 3 — Freinage\nVoiture de 1500 kg freine à -4 m/s².\nForce de freinage ?", 'duration_minutes' => 50, 'order_index' => 3, 'is_free' => false]);

        $m2 = Module::create(['course_id' => $c->id, 'title' => 'Chimie organique', 'description' => 'Groupes fonctionnels, nomenclature et réactions', 'order_index' => 1, 'duration_minutes' => 240]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Groupes fonctionnels essentiels', 'content_type' => 'text', 'content_body' => "# Groupes fonctionnels\n\n| Famille | Groupe | Exemple |\n|---------|--------|----------|\n| Alcool | -OH | Éthanol |\n| Acide carboxylique | -COOH | Acide acétique |\n| Ester | -COO- | Acétate d'éthyle |\n| Aldéhyde | -CHO | Formaldéhyde |\n| Cétone | -CO- | Acétone |\n| Amine | -NH₂ | Méthylamine |\n\n## Règles IUPAC\n1. Identifier la chaîne principale\n2. Numéroter les carbones\n3. Citer les substituants par ordre alphabétique", 'duration_minutes' => 40, 'order_index' => 0, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Réactions d\'oxydoréduction', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=ViAmQivKif0', 'duration_minutes' => 35, 'order_index' => 1, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Synthèse organique et estérification', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=PATtqp4wDmQ', 'duration_minutes' => 45, 'order_index' => 2, 'is_free' => false]);
        $this->command->info('✓ Cours 7 : Physique-Chimie');

        // ═══════════════════════════════════════════════════
        // COURS 8 : Design UI/UX
        // ═══════════════════════════════════════════════════
        $c = Course::create([
            'title'          => 'Initiation au Design UI/UX avec Figma',
            'slug'           => 'initiation-design-ui-ux-figma',
            'description'    => "Découvrez les principes du design d'interfaces utilisateur. Apprenez Figma, les systèmes de design, les wireframes et les prototypes interactifs pour créer des applications et sites web ergonomiques et attrayants.",
            'teacher_id'     => $teacher->id,
            'category_id'    => $info('arts-creativite'),
            'level'          => 'beginner',
            'language'       => 'Français',
            'status'         => 'published',
            'thumbnail'      => 'https://images.unsplash.com/photo-1561070791-2526d30994b5?w=800&h=450&fit=crop',
            'price'          => 18000,
            'duration_hours' => 14,
            'published_at'   => now()->subDays(4),
        ]);
        $m = Module::create(['course_id' => $c->id, 'title' => 'Fondamentaux du Design', 'description' => 'Principes, typographie, couleurs et espace blanc', 'order_index' => 0, 'duration_minutes' => 200]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Différence entre UI et UX', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=RtPnVtXw6HU', 'duration_minutes' => 15, 'order_index' => 0, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Les 10 heuristiques de Nielsen', 'content_type' => 'text', 'content_body' => "# Principes d'ergonomie de Nielsen\n\n1. **Visibilité** — L'interface informe l'utilisateur\n2. **Correspondance** — Vocabulaire familier\n3. **Contrôle** — Permettre d'annuler\n4. **Cohérence** — Suivre les conventions\n5. **Prévention** — Éviter les erreurs\n6. **Reconnaissance** — Minimiser la mémoire\n7. **Flexibilité** — Raccourcis disponibles\n8. **Minimalisme** — Pas d'infos inutiles\n9. **Erreurs** — Messages clairs\n10. **Documentation** — Aide accessible", 'duration_minutes' => 30, 'order_index' => 1, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Théorie des couleurs pour le design', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=AvgCkHrcj90', 'duration_minutes' => 25, 'order_index' => 2, 'is_free' => false]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Typographie : choisir les bonnes polices', 'content_type' => 'text', 'content_body' => "# Typographie en design UI\n\n## Hiérarchie\n- H1 : 32-40px Bold — Titre principal\n- H2 : 24-28px Semibold — Sous-titre\n- Body : 14-16px Regular — Texte\n- Caption : 12px — Légendes\n\n## Règles d'or\n1. Max 2-3 polices par projet\n2. Line-height : 1,5 × taille\n3. Contraste : ratio ≥ 4,5:1\n\n## Polices recommandées\n- Sans-serif : Inter, Poppins, Roboto\n- Serif : Georgia, Playfair Display\n- Code : Fira Code", 'duration_minutes' => 30, 'order_index' => 3, 'is_free' => false]);

        $m2 = Module::create(['course_id' => $c->id, 'title' => 'Figma : de zéro à prototype', 'description' => 'Maîtriser Figma pour créer des maquettes pro', 'order_index' => 1, 'duration_minutes' => 280]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Prise en main de Figma', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=HZuk6Wkx_Eg', 'duration_minutes' => 30, 'order_index' => 0, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Composants et Design System', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=k74IrUNaJVk', 'duration_minutes' => 40, 'order_index' => 1, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Prototypage et animations', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=0BItEzHpJxQ', 'duration_minutes' => 35, 'order_index' => 2, 'is_free' => false]);
        $this->command->info('✓ Cours 8 : Design UI/UX');

        // ═══════════════════════════════════════════════════
        // COURS 9 : Marketing Digital (GRATUIT)
        // ═══════════════════════════════════════════════════
        $c = Course::create([
            'title'          => 'Marketing Digital pour Entrepreneurs Africains',
            'slug'           => 'marketing-digital-entrepreneurs-africains',
            'description'    => "Apprenez à développer votre présence en ligne et à attirer des clients. SEO, réseaux sociaux, email marketing et publicité en ligne — tout ce qu'il faut pour faire croître votre business en Afrique.",
            'teacher_id'     => $teacher->id,
            'category_id'    => $info('sciences'),
            'level'          => 'beginner',
            'language'       => 'Français',
            'status'         => 'published',
            'thumbnail'      => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800&h=450&fit=crop',
            'price'          => 0,
            'duration_hours' => 8,
            'published_at'   => now()->subDays(3),
        ]);
        $m = Module::create(['course_id' => $c->id, 'title' => 'Fondamentaux du Marketing Digital', 'description' => 'Introduction et stratégies de base', 'order_index' => 0, 'duration_minutes' => 150]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Introduction au Marketing Digital', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=bixR-KIJKYM', 'duration_minutes' => 20, 'order_index' => 0, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Les 5 piliers du marketing digital', 'content_type' => 'text', 'content_body' => "# Les 5 piliers\n\n## 1. SEO (Référencement naturel)\nApparaître dans les résultats Google sans payer.\n- Mots-clés pertinents\n- Contenu de qualité\n- Backlinks\n\n## 2. Réseaux sociaux\nFacebook, Instagram, LinkedIn, TikTok.\n- Créer du contenu engageant\n- Interagir avec votre audience\n\n## 3. Email Marketing\nROI moyen : 42€ pour 1€ investi.\n- Newsletter hebdomadaire\n- Séquences automatisées\n\n## 4. Publicité payante\n- Google Ads\n- Facebook/Instagram Ads\n\n## 5. Content Marketing\nBlog, vidéos YouTube, podcasts.", 'duration_minutes' => 30, 'order_index' => 1, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Créer sa stratégie de contenu', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=kLiLdOdUFgQ', 'duration_minutes' => 35, 'order_index' => 2, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Outils gratuits pour débuter', 'content_type' => 'link', 'content_url' => 'https://www.hubspot.com/marketing', 'duration_minutes' => 15, 'order_index' => 3, 'is_free' => true]);

        $m2 = Module::create(['course_id' => $c->id, 'title' => 'Réseaux sociaux et publicité', 'description' => 'Facebook Ads, Instagram, LinkedIn', 'order_index' => 1, 'duration_minutes' => 180]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Facebook & Instagram pour les pros', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=nPhI0G_OEcM', 'duration_minutes' => 40, 'order_index' => 0, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Créer une campagne Facebook Ads', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=ktbHNNMCb8Q', 'duration_minutes' => 45, 'order_index' => 1, 'is_free' => false]);
        $this->command->info('✓ Cours 9 : Marketing Digital');

        // ═══════════════════════════════════════════════════
        // COURS 10 : Entrepreneuriat en Afrique
        // ═══════════════════════════════════════════════════
        $c = Course::create([
            'title'          => 'Créer et Gérer sa Startup en Afrique',
            'slug'           => 'creer-gerer-startup-afrique',
            'description'    => "Guide complet pour lancer votre startup en Afrique : business plan, financement, équipe, marketing et croissance. Des cas d'études réels d'entrepreneurs africains qui ont réussi : Jumia, Flutterwave, Wave, M-Pesa.",
            'teacher_id'     => $teacher->id,
            'category_id'    => $info('histoire-geographie'),
            'level'          => 'intermediate',
            'language'       => 'Français',
            'status'         => 'published',
            'thumbnail'      => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?w=800&h=450&fit=crop',
            'price'          => 30000,
            'duration_hours' => 25,
            'published_at'   => now()->subDays(15),
        ]);
        $m = Module::create(['course_id' => $c->id, 'title' => 'De l\'idée au Business Plan', 'description' => 'Valider votre idée et structurer votre projet', 'order_index' => 0, 'duration_minutes' => 300]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Identifier une opportunité de marché', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=q3xM0XfxJ6Y', 'duration_minutes' => 45, 'order_index' => 0, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Valider son idée avec le Lean Canvas', 'content_type' => 'text', 'content_body' => "# Le Lean Canvas\n\nOutil de validation d'idées en 1 page :\n\n## Les 9 cases\n1. **Problème** — Top 3 problèmes clients\n2. **Solution** — Top 3 fonctionnalités\n3. **Métriques clés** — Indicateurs de succès\n4. **Proposition unique** — Ce qui vous différencie\n5. **Avantage déloyal** — Ce que vous seul avez\n6. **Canaux** — Comment atteindre vos clients\n7. **Segments clients** — Vos clients cibles\n8. **Structure de coûts** — Principaux coûts\n9. **Sources de revenus** — Comment gagner de l'argent\n\n## Exemple : Wave (Sénégal)\n- **Problème :** Transferts d'argent coûteux\n- **Solution :** Application mobile 0% frais\n- **Segment :** Sénégalais non bancarisés\n- **Revenu :** Commission sur change", 'duration_minutes' => 60, 'order_index' => 1, 'is_free' => true]);
        Lesson::create(['module_id' => $m->id, 'title' => 'Rédiger un Business Plan convaincant', 'content_type' => 'text', 'content_body' => "# Structure d'un Business Plan\n\n## 1. Executive Summary (1 page)\n- Vision, mission, valeurs\n- Produit/service en 3 lignes\n- Marché cible et taille\n- Besoin de financement\n\n## 2. Présentation de l'entreprise\n- Historique et statut juridique\n- Localisation et infrastructure\n\n## 3. Analyse de marché\n- Taille du marché (TAM, SAM, SOM)\n- Analyse concurrentielle\n- Tendances sectorielles\n\n## 4. Stratégie commerciale\n- Canaux de distribution\n- Plan marketing et communication\n- Politique tarifaire\n\n## 5. Plan opérationnel\n- Processus de production/service\n- Équipe et organigramme\n\n## 6. Prévisions financières\n- Compte de résultat sur 3 ans\n- Plan de trésorerie\n- Point mort (break-even)", 'duration_minutes' => 90, 'order_index' => 2, 'is_free' => false]);

        $m2 = Module::create(['course_id' => $c->id, 'title' => 'Financement de votre startup', 'description' => 'Options de financement disponibles en Afrique', 'order_index' => 1, 'duration_minutes' => 240]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Les sources de financement en Afrique', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=W5oawMD13Kw', 'duration_minutes' => 40, 'order_index' => 0, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Bootstrapping vs Investment', 'content_type' => 'text', 'content_body' => "# Financer sa startup\n\n## Bootstrapping (autofinancement)\n**Avantages :** Contrôle total, pas de dilution\n**Inconvénients :** Croissance lente\n\n## Love Money\nFamille et amis. Documenter tout par écrit.\n\n## Subventions et prix\n- Fonds Tony Elumelu (5000 USD)\n- Orange Digital Center\n- African Development Bank\n- Programme USAID\n\n## Business Angels\nInvestisseurs individuels : 50K - 500K USD.\nEn échange de 10-25% du capital.\n\n## Venture Capital\n- Partech Africa\n- Ventures Platform\n- Savannah Fund\nTickets : 500K - 5M USD\n\n## Crowdfunding\n- M-Changa (Kenya/Afrique de l'Est)\n- Afrikstart\n- Ulule", 'duration_minutes' => 50, 'order_index' => 1, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Préparer son pitch pour les investisseurs', 'content_type' => 'video', 'content_url' => 'https://www.youtube.com/watch?v=SB16xgtFmco', 'duration_minutes' => 45, 'order_index' => 2, 'is_free' => false]);
        Lesson::create(['module_id' => $m2->id, 'title' => 'Cas d\'étude : Flutterwave, Jumia, Wave', 'content_type' => 'text', 'content_body' => "# Success Stories africaines\n\n## Wave (Sénégal/Côte d'Ivoire)\n- Fondé en 2018 par Paige Freeman\n- Transferts d'argent à 0% de frais\n- Valorisation : 1,7 milliard USD (2021)\n- 8 millions d'utilisateurs\n\n## Flutterwave (Nigeria)\n- Fondé en 2016 par Olugbenga Agboola\n- Infrastructure de paiement Pan-africaine\n- Valorisation : 3 milliards USD\n- Présent dans 34 pays africains\n\n## Jumia (Nigeria)\n- Fondé en 2012\n- E-commerce : \"l'Amazon de l'Afrique\"\n- Coté au NYSE en 2019\n\n## Leçons clés\n1. Résoudre un vrai problème africain\n2. Adapter le modèle au marché local\n3. S'appuyer sur le mobile first\n4. Construire la confiance avec les utilisateurs", 'duration_minutes' => 45, 'order_index' => 3, 'is_free' => false]);
        $this->command->info('✓ Cours 10 : Entrepreneuriat Afrique');

        $this->command->info('');
        $this->command->info('✅ 10 cours réels créés avec succès !');
        $this->command->info('📦 Modules : ' . Module::count());
        $this->command->info('📖 Leçons  : ' . Lesson::count());
    }
}
