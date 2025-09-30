<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Edit Task</h2></x-slot>
    <div class="p-6">
        <form method="POST" action="{{ route('tasks.update',$task) }}" class="bg-white p-4 rounded shadow">
            @method('PUT')
            @include('tasks._form', ['task'=>$task])
            <div class="mt-4">
                <button class="px-3 py-2 bg-indigo-600 text-white rounded">Save</button>
                <a class="ms-2" href="{{ route('tasks.index') }}">Back</a>
            </div>
        </form>
    </div>
</x-app-layout>
