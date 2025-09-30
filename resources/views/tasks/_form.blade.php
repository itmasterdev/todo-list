@csrf
<div class="space-y-3">
    <div>
        <label class="block">Title</label>
        <input name="title" value="{{ old('title', $task->title ?? '') }}" class="border rounded w-full p-2" required>
        @error('title') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
    </div>
    <div>
        <label class="block">Description</label>
        <textarea name="description" class="border rounded w-full p-2">{{ old('description', $task->description ?? '') }}</textarea>
    </div>
    <div class="flex gap-3">
        <div>
            <label class="block">Status</label>
            <select name="status" class="border rounded p-2">
                @foreach($enums['statuses'] as $status)
                    <option value="{{ $status->value }}" @selected(old('status', $task->status->value ?? 'pending') === $status->value)>
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block">Priority</label>
            <select name="priority" class="border rounded p-2">
                @foreach($enums['priorities'] as $priority)
                    <option value="{{ $priority->value }}" @selected(old('priority', $task->priority->value ?? 'medium') === $priority->value)>
                        {{ $priority->label() }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block">Due date</label>
            <input type="date" name="due_date" value="{{ old('due_date', optional($task->due_date ?? null)->toDateString()) }}" class="border rounded p-2">
        </div>
    </div>
</div>
