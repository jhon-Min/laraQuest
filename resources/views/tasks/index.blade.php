<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tasks') }}
            </h2>
            <a href="{{ route('tasks.create') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-white text-sm font-semibold hover:bg-indigo-500">
                New Task
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="rounded-md bg-green-50 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @if ($tasks->isEmpty())
                    <p class="text-gray-600">No tasks yet.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b">
                                    <th class="py-2">Title</th>
                                    <th class="py-2">Category</th>
                                    <th class="py-2">Status</th>
                                    <th class="py-2">Attachment</th>
                                    <th class="py-2">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tasks as $task)
                                    <tr class="border-b">
                                        <td class="py-3">{{ $task->title }}</td>
                                        <td class="py-3">{{ $task->category }}</td>
                                        <td class="py-3">{{ $task->status ? 'Completed' : 'Pending' }}</td>
                                        <td class="py-3">
                                            @if ($task->attachment_path)
                                                <a href="{{ Storage::url($task->attachment_path) }}" class="text-indigo-600 hover:text-indigo-500" target="_blank" rel="noopener">View</a>
                                            @else
                                                <span class="text-gray-400">None</span>
                                            @endif
                                        </td>
                                        <td class="py-3 flex gap-3">
                                            <a href="{{ route('tasks.show', $task) }}" class="text-indigo-600 hover:text-indigo-500">View</a>
                                            <a href="{{ route('tasks.edit', $task) }}" class="text-gray-700 hover:text-gray-900">Edit</a>
                                            <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-500">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $tasks->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
