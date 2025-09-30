<?php

declare(strict_types=1);

namespace Tests\Unit\Policies;

use App\Models\Task;
use App\Models\User;
use App\Policies\TaskPolicy;
use PHPUnit\Framework\TestCase;

final class TaskPolicyTest extends TestCase
{
    public function test_owner_can_view_update_delete(): void
    {
        $policy = new TaskPolicy();

        $owner      = new User(['id' => 10]);
        $foreign    = new User(['id' => 20]);
        $ownedTask  = new Task(['user_id' => 10]);
        $othersTask = new Task(['user_id' => 20]);

        $this->assertTrue($policy->view($owner, $ownedTask));
        $this->assertTrue($policy->update($owner, $ownedTask));
        $this->assertTrue($policy->delete($owner, $ownedTask));

        $this->assertFalse($policy->view($owner, $othersTask));
        $this->assertFalse($policy->update($owner, $othersTask));
        $this->assertFalse($policy->delete($owner, $othersTask));

        $this->assertFalse($policy->view($foreign, $ownedTask));
    }
}
