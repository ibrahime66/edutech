<?php

namespace App\Notifications;

use App\Models\Enrollment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StudentEnrolled extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Enrollment $enrollment) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nouvel étudiant inscrit — ' . $this->enrollment->course->title)
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line($this->enrollment->user->name . ' vient de s\'inscrire à votre cours.')
            ->line('**Cours :** ' . $this->enrollment->course->title)
            ->action('Voir les statistiques', route('teacher.statistics.show', $this->enrollment->course))
            ->line('Continuez le bon travail ! 🎓');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'action'       => 'student_enrolled',
            'student_name' => $this->enrollment->user->name,
            'course_title' => $this->enrollment->course->title,
            'course_id'    => $this->enrollment->course_id,
        ];
    }
}
