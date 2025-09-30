@component('mail::message')

    **Назва:** {{ $task->title }}

    **Статус:** {{ $task->status->label() }}
    **Пріоритет:** {{ $task->priority->label() }}
    @if($task->due_date)
        **Дедлайн:** {{ $task->due_date->toDateString() }}
    @endif

    @component('mail::panel')
        {{ \Illuminate\Support\Str::limit((string) $task->description, 300) }}
    @endcomponent

    @component('mail::button', ['url' => route('tasks.show', $task->id)])
        Відкрити завдання
    @endcomponent

    З повагою,
    {{ config('app.name') }}
@endcomponent
