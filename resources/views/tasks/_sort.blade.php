<div class="flex items-end gap-2">
    <form method="GET" action="{{ route('tasks.index') }}" class="flex flex-wrap gap-2 items-end">
        <div>
            <label class="block text-sm text-gray-600 mb-1">Сортировать по</label>
            <select name="sort" class="border rounded p-2">
                @php $current = $sort['field'] ?? 'created_at'; @endphp
                <option value="created_at" @selected($current==='created_at')>Дата создания</option>
                <option value="due_date"   @selected($current==='due_date')>Срок</option>
                <option value="title"      @selected($current==='title')>Заголовок</option>
            </select>
        </div>

        <div>
            <label class="block text-sm text-gray-600 mb-1">Направление</label>
            <select name="direction" class="border rounded p-2">
                @php $dir = $sort['direction'] ?? 'desc'; @endphp
                <option value="asc"  @selected($dir==='asc')>По возрастанию</option>
                <option value="desc" @selected($dir==='desc')>По убыванию</option>
            </select>
        </div>

        {{-- Сохраняем текущие фильтры при изменении сортировки --}}
        <input type="hidden" name="status"   value="{{ $filters['status'] ?? '' }}">
        <input type="hidden" name="priority" value="{{ $filters['priority'] ?? '' }}">
        <input type="hidden" name="due_from" value="{{ $filters['due_from'] ?? '' }}">
        <input type="hidden" name="due_to"   value="{{ $filters['due_to'] ?? '' }}">

        <button class="px-3 py-2 bg-indigo-600 text-white rounded">Применить</button>

        {{-- Быстрый сброс только сортировки, сохранив фильтры --}}
        <button type="submit" class="px-3 py-2 border rounded"
                onclick="this.form.sort.value='created_at'; this.form.direction.value='desc'">
            Сбросить сортировку
        </button>
    </form>
</div>
