<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TaskIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'status'    => ['nullable', Rule::enum(TaskStatus::class)],
            'priority'  => ['nullable', Rule::enum(TaskPriority::class)],
            'due_from'  => ['nullable', 'date'],
            'due_to'    => ['nullable', 'date', 'after_or_equal:due_from'],
            'sort'      => ['nullable', Rule::in(['created_at', 'due_date', 'title'])],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
        ];
    }
}
