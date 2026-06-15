<?php

namespace App\Services;

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use App\Notifications\CourseSubmittedForReview;
use App\Notifications\CourseApproved;
use App\Notifications\CourseRejected;

class CoursePublishService
{
    /**
     * Submit a course for admin review.
     *
     * @param Course $course
     * @return bool
     * @throws \Exception
     */
    public function submitForReview(Course $course): bool
    {
        // Vérifier que le cours peut être soumis
        if (!$this->canBeSubmitted($course)) {
            throw new \Exception('Le cours ne peut pas être soumis. Assurez-vous qu\'il contient au moins 1 module et 2 leçons.');
        }

        // Vérifier que le cours n'est pas déjà publié
        if ($course->status === 'published') {
            throw new \Exception('Ce cours est déjà publié.');
        }

        // Vérifier que le cours n'est pas déjà en attente
        if ($course->status === 'under_review') {
            throw new \Exception('Ce cours est déjà en attente de validation.');
        }

        // Mettre à jour le statut
        $course->update([
            'status' => 'under_review',
            'rejection_reason' => null, // Effacer les anciennes raisons de rejet
        ]);

        // Notifier les admins
        $admins = User::where('role', 'admin')->get();
        Notification::send($admins, new CourseSubmittedForReview($course));

        return true;
    }

    /**
     * Approve a course (admin action).
     *
     * @param Course $course
     * @return bool
     */
    public function approve(Course $course): bool
    {
        if ($course->status !== 'under_review') {
            throw new \Exception('Seuls les cours en attente de validation peuvent être approuvés.');
        }

        // Mettre à jour le statut
        $course->update([
            'status' => 'published',
            'published_at' => now(),
            'rejection_reason' => null,
        ]);

        // Notifier l'enseignant
        $course->teacher->notify(new CourseApproved($course));

        return true;
    }

    /**
     * Reject a course (admin action).
     *
     * @param Course $course
     * @param string $reason
     * @return bool
     */
    public function reject(Course $course, string $reason): bool
    {
        if ($course->status !== 'under_review') {
            throw new \Exception('Seuls les cours en attente de validation peuvent être rejetés.');
        }

        if (empty($reason)) {
            throw new \Exception('Vous devez fournir une raison pour le rejet.');
        }

        // Mettre à jour le statut
        $course->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
        ]);

        // Notifier l'enseignant
        $course->teacher->notify(new CourseRejected($course, $reason));

        return true;
    }

    /**
     * Unpublish a course (revert to draft).
     *
     * @param Course $course
     * @return bool
     */
    public function unpublish(Course $course): bool
    {
        if ($course->status !== 'published') {
            throw new \Exception('Seuls les cours publiés peuvent être dépubliés.');
        }

        // Vérifier qu'il n'y a pas d'inscriptions actives
        if ($course->enrollments()->count() > 0) {
            throw new \Exception('Impossible de dépublier un cours avec des étudiants inscrits.');
        }

        $course->update([
            'status' => 'draft',
            'published_at' => null,
        ]);

        return true;
    }

    /**
     * Check if a course can be submitted for review.
     *
     * @param Course $course
     * @return bool
     */
    public function canBeSubmitted(Course $course): bool
    {
        // Au moins 1 module
        if ($course->modules()->count() === 0) {
            return false;
        }

        // Au moins 2 leçons au total
        $totalLessons = $course->modules()
            ->withCount('lessons')
            ->get()
            ->sum('lessons_count');

        if ($totalLessons < 2) {
            return false;
        }

        // Tous les champs requis sont remplis
        if (empty($course->title) || empty($course->description) || empty($course->category_id)) {
            return false;
        }

        return true;
    }

    /**
     * Get submission validation errors.
     *
     * @param Course $course
     * @return array
     */
    public function getSubmissionErrors(Course $course): array
    {
        $errors = [];

        if ($course->modules()->count() === 0) {
            $errors[] = 'Le cours doit contenir au moins 1 module.';
        }

        $totalLessons = $course->modules()
            ->withCount('lessons')
            ->get()
            ->sum('lessons_count');

        if ($totalLessons < 2) {
            $errors[] = 'Le cours doit contenir au moins 2 leçons.';
        }

        if (empty($course->title)) {
            $errors[] = 'Le titre du cours est obligatoire.';
        }

        if (empty($course->description)) {
            $errors[] = 'La description du cours est obligatoire.';
        }

        if (empty($course->category_id)) {
            $errors[] = 'La catégorie du cours est obligatoire.';
        }

        if (!$course->thumbnail) {
            $errors[] = 'Une image de couverture est recommandée.';
        }

        return $errors;
    }

    /**
     * Get course completion percentage.
     *
     * @param Course $course
     * @return int
     */
    public function getCompletionPercentage(Course $course): int
    {
        $totalChecks = 0;
        $completedChecks = 0;

        // Titre (10%)
        $totalChecks++;
        if (!empty($course->title)) {
            $completedChecks++;
        }

        // Description (15%)
        $totalChecks++;
        if (!empty($course->description) && strlen($course->description) >= 50) {
            $completedChecks++;
        }

        // Catégorie (10%)
        $totalChecks++;
        if ($course->category_id) {
            $completedChecks++;
        }

        // Thumbnail (15%)
        $totalChecks++;
        if ($course->thumbnail) {
            $completedChecks++;
        }

        // Niveau (10%)
        $totalChecks++;
        if ($course->level) {
            $completedChecks++;
        }

        // Au moins 1 module (20%)
        $totalChecks++;
        if ($course->modules()->count() > 0) {
            $completedChecks++;
        }

        // Au moins 2 leçons (20%)
        $totalChecks++;
        $totalLessons = $course->modules()->withCount('lessons')->get()->sum('lessons_count');
        if ($totalLessons >= 2) {
            $completedChecks++;
        }

        return (int) (($completedChecks / $totalChecks) * 100);
    }
}
