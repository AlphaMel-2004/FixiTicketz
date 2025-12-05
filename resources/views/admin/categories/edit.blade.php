<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Edit Category') }}
        </h2>
    </x-slot>

    <div class="card max-w-2xl mx-auto">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-bold mb-2">Name</label>
                <input type="text" name="name" class="input-field" value="{{ $category->name }}" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-bold mb-2">Description</label>
                <textarea name="description" class="input-field h-32">{{ $category->description }}</textarea>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="btn-primary">Update Category</button>
            </div>
        </form>
    </div>
</x-app-layout>
