<?php

declare(strict_types=1);

namespace Tests\Unit\Enums;

use App\Enums\TaskStatus;
use PHPUnit\Framework\TestCase;

final class TaskStatusTest extends TestCase
{
    public function test_values_list_is_correct(): void
    {
        $this->assertSame(['pending', 'in_progress', 'done'], TaskStatus::values());
    }

    public function test_labels_are_correct(): void
    {
        $this->assertSame('Чернетка', TaskStatus::Pending->label());
        $this->assertSame('В роботі', TaskStatus::InProgress->label());
        $this->assertSame('Готово',    TaskStatus::Done->label());
    }

    public function test_badge_classes_are_non_empty_strings(): void
    {
        foreach (TaskStatus::cases() as $case) {
            $cls = $case->twBadge();
            $this->assertIsString($cls);
            $this->assertNotSame('', $cls);
        }
    }
}
