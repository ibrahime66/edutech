<?php

namespace App\Policies;

use App\Models\{User, Quiz};
use App\Models\Enrollment;

class QuizPolicy
{
    /**
     * L'enseignant peut voir un quiz s'il est le propriétaire du cours.
     * L'étudiant peut voir un quiz s'il est inscrit au cours.
     */
    public function view(User $user, Quiz $quiz): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'teacher') {
            return $quiz->course->teacher_id === $user->id;
        }

        if ($user->role === 'student') {
            return Enrollment::where('user_id', $user->id)
                ->where('course_id', $quiz->course_id)
                ->exists();
        }

        return false;
    }

    /**
     * Seul l'enseignant propriétaire du cours peut créer un quiz.
     */
    public function create(User $user, Quiz $quiz): bool
    {
        return $user->role === 'teacher'
            && $quiz->course->teacher_id === $user->id;
    }

    /**
     * Seul l'enseignant propriétaire peut modifier un quiz.
     */
    public function update(User $user, Quiz $quiz): bool
    {
        return $user->role === 'teacher'
            && $quiz->course->teacher_id === $user->id;
    }

    /**
     * Seul l'enseignant propriétaire peut supprimer un quiz.
     */
    public function delete(User $user, Quiz $quiz): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        return $user->role === 'teacher'
            && $quiz->course->teacher_id === $user->id;
    }

    /**
     * L'étudiant peut tenter un quiz s'il est inscrit au cours
     * et qu'il lui reste des tentatives.
     */
    public function attempt(User $user, Quiz $quiz): bool
    {
        if ($user->role !== 'student') {
            return false;
        }

        return Enrollment::where('user_id', $user->id)
            ->where('course_id', $quiz->course_id)
            ->exists();
    }
}
