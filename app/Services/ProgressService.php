<?php

namespace App\Services;

use App\Models\{User, Course, Enrollment, ProgressRecord, QuizResult};
use Illuminate\Support\Collection;

class ProgressService
{
    /**
     * Calcule la progression d'un utilisateur dans un cours.
     *
     * @return array{total: int, completed: int, percentage: float, time_spent: int}
     */
    public function getCourseProgress(User $user, Course $course): array
    {
        // S'assurer que modules et leçons sont chargés
        if (!$course->relationLoaded('modules') || !$course->modules->first()?->relationLoaded('lessons')) {
            $course->load('modules.lessons');
        }

        $totalLessons = $course->modules->sum(fn($m) => $m->lessons->count());

        if ($totalLessons === 0) {
            return [
                'total'      => 0,
                'completed'  => 0,
                'percentage' => 0.0,
                'time_spent' => 0,
            ];
        }

        $lessonIds = $course->modules->pluck('lessons')->flatten()->pluck('id');

        $records = ProgressRecord::where('user_id', $user->id)
            ->whereIn('lesson_id', $lessonIds)
            ->selectRaw('SUM(CASE WHEN completed = 1 THEN 1 ELSE 0 END) as completed_count, SUM(COALESCE(watch_duration_seconds, 0)) as time_spent')
            ->first();

        $completed  = (int) ($records->completed_count ?? 0);
        $timeSpent  = (int) ($records->time_spent ?? 0);
        $percentage = round(($completed / $totalLessons) * 100, 1);

        return [
            'total'      => $totalLessons,
            'completed'  => $completed,
            'percentage' => $percentage,
            'time_spent' => $timeSpent,
        ];
    }

    /**
     * Calcule la progression pour une collection de cours.
     *
     * @param  Collection<Course>  $courses
     * @return Collection  — chaque élément : ['course', 'total_lessons', 'completed_lessons', 'progress_percentage', 'time_spent']
     */
    public function getCoursesProgress(User $user, Collection $courses): Collection
    {
        // Pré-charger les relations si nécessaire
        $courses->each(function ($course) {
            if (!$course->relationLoaded('modules') || !$course->modules->first()?->relationLoaded('lessons')) {
                $course->load('modules.lessons');
            }
        });

        // Récupérer tous les IDs de leçons en une seule fois
        $allLessonIds = $courses->flatMap(fn($c) => $c->modules->pluck('lessons')->flatten()->pluck('id'));

        // Une seule requête pour tous les progress records
        $allRecords = ProgressRecord::where('user_id', $user->id)
            ->whereIn('lesson_id', $allLessonIds)
            ->get()
            ->groupBy('lesson_id');

        return $courses->map(function (Course $course) use ($user, $allRecords) {
            $totalLessons = $course->modules->sum(fn($m) => $m->lessons->count());

            if ($totalLessons === 0) {
                return [
                    'course'              => $course,
                    'total_lessons'       => 0,
                    'completed_lessons'   => 0,
                    'progress_percentage' => 0.0,
                    'time_spent'          => 0,
                ];
            }

            $lessonIds = $course->modules->pluck('lessons')->flatten()->pluck('id');

            $completed = 0;
            $timeSpent = 0;

            foreach ($lessonIds as $id) {
                $record = $allRecords->get($id)?->first();
                if ($record) {
                    if ($record->completed) $completed++;
                    $timeSpent += $record->watch_duration_seconds ?? 0;
                }
            }

            return [
                'course'              => $course,
                'total_lessons'       => $totalLessons,
                'completed_lessons'   => $completed,
                'progress_percentage' => round(($completed / $totalLessons) * 100, 1),
                'time_spent'          => $timeSpent,
            ];
        });
    }

    /**
     * Formate une durée en secondes en chaîne lisible.
     */
    public function formatDuration(int $seconds): string
    {
        $hours   = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);

        if ($hours > 0) {
            return "{$hours}h {$minutes}min";
        }

        return "{$minutes} minutes";
    }

    /**
     * Vérifie si un étudiant a complété 100% du cours.
     */
    public function isCourseCompleted(User $user, Course $course): bool
    {
        $progress = $this->getCourseProgress($user, $course);
        return $progress['total'] > 0 && $progress['completed'] >= $progress['total'];
    }
}
