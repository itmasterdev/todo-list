<?php

namespace Tests\Feature\Jobs;

use App\Jobs\SendDueSoonReminders;
use App\Mail\TaskPriorityMail;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SendDueSoonRemindersTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_sends_reminder_emails_for_tomorrows_tasks(): void
    {
        Mail::fake();

        $user = User::factory()->create();
        $task = Task::factory()->create([
            'user_id' => $user->id,
            'due_date' => Carbon::tomorrow(),
        ]);

        (new SendDueSoonReminders())->handle();

        Mail::assertQueued(TaskPriorityMail::class, function ($mail) use ($task) {
            return $mail->hasTo($task->user->email);
        });
    }

    public function test_it_does_not_send_emails_for_other_dates(): void
    {
        Mail::fake();

        $user = User::factory()->create();
        Task::factory()->create([
            'user_id' => $user->id,
            'due_date' => Carbon::today(),
        ]);

        (new SendDueSoonReminders())->handle();

        Mail::assertNothingQueued();
    }
}
