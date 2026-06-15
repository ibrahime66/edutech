<?php

namespace App\Notifications;

use App\Models\Course;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CourseRejected extends Notification implements ShouldQueue
{
    use Queueable;

    protected Course $course;
    protected string $reason;

    /**
     * Create a new notification instance.
     */
    public function __construct(Course $course, string $reason)
    {
        $this->course = $course;
        $this->reason = $reason;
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
            ->subject('Votre cours nécessite des modifications - ' . $this->course->title)
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Votre cours a été examiné mais nécessite quelques modifications avant d\'être publié.')
            ->line('**Cours :** ' . $this->course->title)
            ->line('**Raison du rejet :**')
            ->line($this->reason)
            ->action('Modifier mon cours', route('teacher.courses.edit', $this->course))
            ->line('Une fois les modifications effectuées, vous pourrez soumettre à nouveau votre cours pour validation.')
            ->line('N\'hésitez pas à nous contacter si vous avez des questions.');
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
            'action' => 'course_rejected',
            'reason' => $this->reason,
        ];
    }
}
