<?php

declare(strict_types=1);

namespace Tests\Feature\Task;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class DueDateRuleWebTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_form_rejects_past_due_date(): void
    {
        $this->actingAs(User::factory()->create());

        $yesterday = now()->subDay()->toDateString();

        $this->post('/tasks', [
            'title' => 'Past',
            'due_date' => $yesterday,
        ])->assertRedirect()
        ->assertSessionHasErrors('due_date');
    }
}
