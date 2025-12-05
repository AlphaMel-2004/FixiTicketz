<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Edit Knowledge Base Article') }}
        </h2>
    </x-slot>

    <div class="card max-w-2xl mx-auto">
        <form method="POST" action="{{ route('knowledge-base.update', $article) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="title" class="block text-gray-300 text-sm font-bold mb-2">Title</label>
                <input type="text" name="title" id="title" class="input-field" value="{{ old('title', $article->title) }}" required>
                @error('title')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="category_id" class="block text-gray-300 text-sm font-bold mb-2">Category</label>
                <select name="category_id" id="category_id" class="input-field" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="content" class="block text-gray-300 text-sm font-bold mb-2">Content</label>
                <textarea name="content" id="content" rows="10" class="input-field" required>{{ old('content', $article->content) }}</textarea>
                @error('content')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end">
                <a href="{{ route('knowledge-base.index') }}" class="btn-secondary mr-2">Cancel</a>
                <button type="submit" class="btn-primary">Update Article</button>
            </div>
        </form>
    </div>
</x-app-layout>
