<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit Task') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('tasks.update', $task) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="title" :value="__('Title')" />
                        <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title', $task->title)" required autofocus />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" :value="__('Description')" />
                        <textarea id="description" name="description" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" rows="4" required>{{ old('description', $task->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="category" :value="__('Category')" />
                        <input id="category" name="category" type="text" list="category-options" value="{{ old('category', $task->category) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required />
                        <datalist id="category-options">
                            @foreach ($categories as $category)
                                <option value="{{ $category->name }}"></option>
                            @endforeach
                        </datalist>
                        <x-input-error :messages="$errors->get('category')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-2">
                        <input id="status" type="checkbox" name="status" value="1" @checked(old('status', $task->status)) class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <label for="status" class="text-sm text-gray-700">Mark as completed</label>
                    </div>

                    <div>
                        <x-input-label for="attachment" :value="__('Attachment Image')" />
                        <input id="attachment" name="attachment" type="file" accept="image/*" class="mt-1 block w-full text-sm text-gray-700" />
                        <x-input-error :messages="$errors->get('attachment')" class="mt-2" />
                    </div>

                    @if ($task->attachment_path)
                        <p class="text-sm text-gray-600">
                            Current: <a href="{{ Storage::url($task->attachment_path) }}" class="text-indigo-600 hover:text-indigo-500" target="_blank" rel="noopener">View attachment</a>
                        </p>
                    @endif

                    <div class="flex items-center gap-3">
                        <x-primary-button>{{ __('Update Task') }}</x-primary-button>
                        <a href="{{ route('tasks.show', $task) }}" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
