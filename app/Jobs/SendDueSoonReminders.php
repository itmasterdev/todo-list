<?php
declare(strict_types=1);

namespace App\Jobs;

use App\Mail\TaskPriorityMail;
use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

final class SendDueSoonReminders implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 60;

    public function handle(): void
    {
        $tomorrow = Carbon::tomorrow();
        Task::with('user')
            ->whereDate('due_date', $tomorrow)
            ->get()
            ->each(function (Task $t) {
                Log::info('Reminder queued', ['task_id' => $t->id]);
                Mail::to($t->user->email)->queue(new TaskPriorityMail($t, $t->priority));
            });
    }
}
