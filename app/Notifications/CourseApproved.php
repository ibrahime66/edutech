<?php

namespace App\Notifications;

use App\Models\Course;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CourseApproved extends Notification implements ShouldQueue
{
    use Queueable;

    protected Course $course;

    /**
     * Create a new notification instance.
     */
    public function __construct(Course $course)
    {
        $this->course = $course;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Félicitations ! Votre cours a été approuvé - ' . $this->course->title)
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Excellente nouvelle ! Votre cours a été approuvé et est maintenant publié.')
            ->line('**Cours :** ' . $this->course->title)
            ->line('**Date de publication :** ' . $this->course->published_at->format('d/m/Y'))
            ->action('Voir mon cours', route('teacher.courses.show', $this->course))
            ->line('Les étudiants peuvent maintenant s\'inscrire à votre cours.')
            ->line('Félicitations pour votre contribution à l\'éducation ! 🎉');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'course_id' => $this->course->id,
            'course_title' => $this->course->title,
            'action' => 'course_approved',
            'published_at' => $this->course->published_at,
        ];
    }
}
