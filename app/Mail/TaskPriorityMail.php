<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

final class TaskPriorityMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Task $task) {}

    public function envelope(): Envelope
    {
        $subject = match ($this->task->priority) {
            'low' => "Приоритет low: {$this->task->title}",
            'medium' => "Приоритет medium: {$this->task->title}",
            'high' => "Приоритет high: {$this->task->title}",
        };

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.tasks.changed',
            with: ['task' => $this->task],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
