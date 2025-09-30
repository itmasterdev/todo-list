<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">{{ $task->title }}</h2></x-slot>
    <div class="p-6">
        <div class="bg-white p-4 rounded shadow">
            <p class="mb-2">{{ $task->description ?? '—' }}</p>
            <p>
                Status:
                <span class="inline-flex items-center rounded px-2 py-0.5 text-xs font-medium {{ $task->status->twBadge() }}">
                    {{ $task->status->label() }}
                </span>
                |
                Priority:
                <span class="inline-flex items-center rounded px-2 py-0.5 text-xs font-medium {{ $task->priority->twBadge() }}">
                    {{ $task->priority->label() }}
                </span>
                |
                Due: <b>{{ optional($task->due_date)->toDateString() ?? '—' }}</b>
            </p>
        </div>
        <div class="mt-4">
            <a class="text-indigo-600" href="{{ route('tasks.edit',$task) }}">Edit</a>
            <a class="ms-3" href="{{ route('tasks.index') }}">Back</a>
        </div>
    </div>
</x-app-layout>
