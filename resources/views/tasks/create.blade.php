<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">New Task</h2></x-slot>
    <div class="p-6">
        <form method="POST" action="{{ route('tasks.store') }}" class="bg-white p-4 rounded shadow">
            @include('tasks._form')
            <div class="mt-4">
                <button class="px-3 py-2 bg-blue-600 text-white rounded">Create</button>
                <a class="ms-2" href="{{ route('tasks.index') }}">Back</a>
            </div>
        </form>
    </div>
</x-app-layout>
