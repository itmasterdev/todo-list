<?php

declare(strict_types=1);

namespace Tests\Unit\Enums;

use App\Enums\TaskPriority;
use PHPUnit\Framework\TestCase;

final class TaskPriorityTest extends TestCase
{
    public function test_values_list_is_correct(): void
    {
        $this->assertSame(['low', 'medium', 'high'], TaskPriority::values());
    }

    public function test_labels_are_correct(): void
    {
        $this->assertSame('Низький',  TaskPriority::Low->label());
        $this->assertSame('Середній', TaskPriority::Medium->label());
        $this->assertSame('Високий',  TaskPriority::High->label());
    }

    public function test_badge_classes_are_non_empty_strings(): void
    {
        foreach (TaskPriority::cases() as $case) {
            $cls = $case->twBadge();
            $this->assertIsString($cls);
            $this->assertNotSame('', $cls);
        }
    }
}
