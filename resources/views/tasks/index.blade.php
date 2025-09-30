<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Tasks</h2>
    </x-slot>

    <div class="p-6 space-y-4">
        <div class="bg-white rounded shadow p-4">
            @include('tasks._filters')
            <br/>
            @include('tasks._sort')
        </div>
        <div class="bg-white rounded shadow p-4">
            <a href="{{ route('tasks.create') }}" class="px-3 py-2 bg-blue-600 text-white rounded">+ New</a>
        </div>

        <table class="w-full bg-white shadow rounded overflow-hidden">
            <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Title</th>
                <th class="p-3">Status</th>
                <th class="p-3">Priority</th>
                <th class="p-3">Due</th>
                <th class="p-3"></th>
            </tr>
            </thead>
            <tbody>
            @foreach($tasks as $t)
                <tr class="border-t">
                    <td class="p-3"><a class="text-blue-600" href="{{ route('tasks.show',$t) }}">{{ $t->title }}</a></td>
                    <td class="p-3">
                        <span class="inline-flex items-center rounded px-2 py-0.5 text-xs font-medium {{ $t->status->twBadge() }}">
                            {{ $t->status->label() }}
                        </span>
                    </td>
                    <td class="p-3">
                        <span class="inline-flex items-center rounded px-2 py-0.5 text-xs font-medium {{ $t->priority->twBadge() }}">
                            {{ $t->priority->label() }}
                        </span>
                    </td>
                    <td class="p-3">{{ optional($t->due_date)->toDateString() ?? '—' }}</td>
                    <td class="p-3 text-right">
                        <a class="text-indigo-600" href="{{ route('tasks.edit',$t) }}">Edit</a>
                        <form class="inline" method="POST" action="{{ route('tasks.destroy',$t) }}"
                              onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 ms-2">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $tasks->links() }}</div>
    </div>
</x-app-layout>
