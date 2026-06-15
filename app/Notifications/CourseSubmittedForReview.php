<?php

namespace App\Notifications;

use App\Models\Course;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CourseSubmittedForReview extends Notification implements ShouldQueue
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
            ->subject('Nouveau cours à valider - ' . $this->course->title)
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Un nouveau cours a été soumis pour validation.')
            ->line('**Cours :** ' . $this->course->title)
            ->line('**Enseignant :** ' . $this->course->teacher->name)
            ->line('**Catégorie :** ' . $this->course->category->name)
            ->action('Valider le cours', route('admin.courses.review', $this->course))
            ->line('Merci de valider ce cours dès que possible.');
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
            'teacher_name' => $this->course->teacher->name,
            'action' => 'course_submitted',
        ];
    }
}
