<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    /**
     * Determine whether the user can view any courses.
     */
    public function viewAny(User $user): bool
    {
        // Admins et enseignants peuvent voir tous les cours
        return in_array($user->role, ['admin', 'teacher']);
    }

    /**
     * Determine whether the user can view the course.
     */
    public function view(User $user, Course $course): bool
    {
        // Admin peut voir tous les cours
        if ($user->role === 'admin') {
            return true;
        }
        
        // Enseignant peut voir ses propres cours
        if ($user->role === 'teacher' && $course->teacher_id === $user->id) {
            return true;
        }
        
        // Étudiant peut voir les cours publiés
        if ($user->role === 'student' && $course->status === 'published') {
            return true;
        }
        
        return false;
    }

    /**
     * Determine whether the user can create courses.
     */
    public function create(User $user): bool
    {
        // Seuls les enseignants et admins peuvent créer des cours
        return in_array($user->role, ['teacher', 'admin']);
    }

    /**
     * Determine whether the user can update the course.
     */
    public function update(User $user, Course $course): bool
    {
        // Admin peut modifier tous les cours
        if ($user->role === 'admin') {
            return true;
        }
        
        // Enseignant peut modifier ses propres cours
        if ($user->role === 'teacher' && $course->teacher_id === $user->id) {
            return true;
        }
        
        return false;
    }

    /**
     * Determine whether the user can delete the course.
     */
    public function delete(User $user, Course $course): bool
    {
        // Admin peut supprimer tous les cours
        if ($user->role === 'admin') {
            return true;
        }
        
        // Enseignant peut supprimer ses propres cours (seulement si draft)
        if ($user->role === 'teacher' && $course->teacher_id === $user->id) {
            return $course->status === 'draft';
        }
        
        return false;
    }

    /**
     * Determine whether the user can restore the course.
     */
    public function restore(User $user, Course $course): bool
    {
        // Seul l'admin peut restaurer
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can permanently delete the course.
     */
    public function forceDelete(User $user, Course $course): bool
    {
        // Seul l'admin peut supprimer définitivement
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can submit course for review.
     */
    public function submitForReview(User $user, Course $course): bool
    {
        // Enseignant peut soumettre son propre cours si draft ou rejected
        return $user->role === 'teacher'
            && $course->teacher_id === $user->id
            && in_array($course->status, ['draft', 'rejected']);
    }

    /**
     * Determine whether the user can approve/reject courses.
     */
    public function moderate(User $user, Course $course): bool
    {
        // Seul l'admin peut valider/rejeter
        return $user->role === 'admin' && $course->status === 'under_review';
    }
}
