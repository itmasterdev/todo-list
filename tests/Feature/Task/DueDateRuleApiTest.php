<?php

declare(strict_types=1);

namespace Tests\Feature\Task;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

final class DueDateRuleApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_cannot_create_with_past_due_date(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $yesterday = now()->subDay()->toDateString();

        $this->postJson('/api/tasks', [
            'title' => 'Past',
            'due_date' => $yesterday,
        ])->assertStatus(422)
            ->assertJson(['message' => 'Дата дедлайну не може бути в минулому.']);
    }
}
