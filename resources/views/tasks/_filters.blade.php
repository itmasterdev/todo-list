<div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">

    <form method="GET" action="{{ route('tasks.index') }}" class="flex flex-wrap gap-2 items-end">
        <div>
            <label class="block text-sm text-gray-600 mb-1">Статус</label>
            <select name="status" class="border rounded p-2">
                <option value="">Любой</option>
                @foreach($enums['statuses'] as $s)
                    <option value="{{ $s->value }}" @selected(($filters['status'] ?? '') === $s->value)>
                        {{ $s->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm text-gray-600 mb-1">Приоритет</label>
            <select name="priority" class="border rounded p-2">
                <option value="">Любой</option>
                @foreach($enums['priorities'] as $p)
                    <option value="{{ $p->value }}" @selected(($filters['priority'] ?? '') === $p->value)>
                        {{ $p->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm text-gray-600 mb-1">Срок с</label>
            <input type="date" name="due_from" value="{{ $filters['due_from'] ?? '' }}" class="border rounded p-2">
        </div>

        <div>
            <label class="block text-sm text-gray-600 mb-1">Срок по</label>
            <input type="date" name="due_to" value="{{ $filters['due_to'] ?? '' }}" class="border rounded p-2">
        </div>

        {{-- Сохраняем текущую сортировку при применении фильтров --}}
        <input type="hidden" name="sort" value="{{ $sort['field'] ?? 'created_at' }}">
        <input type="hidden" name="direction" value="{{ $sort['direction'] ?? 'desc' }}">

        <button class="px-3 py-2 bg-gray-800 text-white rounded">Фильтровать</button>

        <a href="{{ route('tasks.index') }}" class="px-3 py-2 border rounded">
            Сбросить
        </a>
    </form>
</div>
