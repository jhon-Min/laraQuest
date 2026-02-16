<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Task Details') }}</h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('tasks.edit', $task) }}" class="text-sm text-indigo-600 hover:text-indigo-500">Edit</a>
                <a href="{{ route('tasks.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="rounded-md bg-green-50 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                <div>
                    <p class="text-sm text-gray-500">Title</p>
                    <p class="text-lg text-gray-900">{{ $task->title }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Description</p>
                    <p class="text-gray-900 whitespace-pre-line">{{ $task->description }}</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Category</p>
                        <p class="text-gray-900">{{ $task->category }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Status</p>
                        <p class="text-gray-900">{{ $task->status ? 'Completed' : 'Pending' }}</p>
                    </div>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Attachment</p>
                    @if ($task->attachment_path)
                        <img src="{{ Storage::url($task->attachment_path) }}" alt="Task attachment" class="mt-2 max-h-64 rounded border border-gray-200">
                    @else
                        <p class="text-gray-400">No attachment.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
