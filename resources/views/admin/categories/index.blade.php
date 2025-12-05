<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Categories') }}
            </h2>
            <button x-data="" x-on:click="$dispatch('open-modal', 'create-category')" class="btn-primary">
                Create Category
            </button>
        </div>
    </x-slot>

    <div class="card overflow-x-auto" x-data="{ deleteUrl: '' }">
        <table class="w-full text-left text-gray-300">
            <thead class="text-xs text-gray-400 uppercase bg-gray-800">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Name</th>
                    <th class="px-6 py-3">Description</th>
                    <th class="px-6 py-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                    <tr class="border-b border-gray-800 hover:bg-gray-800 transition-colors">
                        <td class="px-6 py-4">{{ $category->id }}</td>
                        <td class="px-6 py-4 font-medium text-white">{{ $category->name }}</td>
                        <td class="px-6 py-4">{{ $category->description }}</td>
                        <td class="px-6 py-4 flex space-x-2">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-400 hover:text-blue-300">Edit</a>
                            <button 
                                x-on:click="deleteUrl = '{{ route('admin.categories.destroy', $category) }}'; $dispatch('open-modal', 'confirm-delete')"
                                class="text-red-400 hover:text-red-300"
                            >
                                Delete
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Create Category Modal -->
        <x-modal name="create-category" :show="$errors->any()" focusable>
            <div class="p-6">
                <h2 class="text-lg font-medium text-white mb-4">Create Category</h2>
                <form method="POST" action="{{ route('admin.categories.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-400 text-sm font-bold mb-2">Name</label>
                        <input type="text" name="name" class="input-field" required value="{{ old('name') }}">
                        @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-400 text-sm font-bold mb-2">Description</label>
                        <textarea name="description" class="input-field h-32">{{ old('description') }}</textarea>
                        @error('description') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" x-on:click="$dispatch('close-modal', 'create-category')" class="btn-secondary">Cancel</button>
                        <button type="submit" class="btn-primary">Create</button>
                    </div>
                </form>
            </div>
        </x-modal>

        <!-- Delete Confirmation Modal -->
        <x-modal name="confirm-delete" focusable>
            <div class="p-6">
                <h2 class="text-lg font-medium text-white">Delete Category</h2>
                <p class="mt-1 text-sm text-gray-400">Are you sure you want to delete this category? This action cannot be undone.</p>
                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" x-on:click="$dispatch('close-modal', 'confirm-delete')" class="btn-secondary">Cancel</button>
                    <form method="POST" :action="deleteUrl">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition-colors">Delete</button>
                    </form>
                </div>
            </div>
        </x-modal>
    </div>
</x-app-layout>
