<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Edit Ticket Template') }}
        </h2>
    </x-slot>

    <div class="card max-w-2xl mx-auto">
        <form method="POST" action="{{ route('admin.ticket-templates.update', $template) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="title" class="block text-gray-300 text-sm font-bold mb-2">Title</label>
                <input type="text" name="title" id="title" class="input-field" value="{{ old('title', $template->title) }}" required>
                @error('title')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="category_id" class="block text-gray-300 text-sm font-bold mb-2">Category (Optional)</label>
                <select name="category_id" id="category_id" class="input-field">
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $template->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="priority" class="block text-gray-300 text-sm font-bold mb-2">Priority (Optional)</label>
                <select name="priority" id="priority" class="input-field">
                    <option value="">Select Priority</option>
                    <option value="low" {{ old('priority', $template->priority) == 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ old('priority', $template->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ old('priority', $template->priority) == 'high' ? 'selected' : '' }}>High</option>
                    <option value="critical" {{ old('priority', $template->priority) == 'critical' ? 'selected' : '' }}>Critical</option>
                </select>
                @error('priority')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="block text-gray-300 text-sm font-bold mb-2">Description / Content</label>
                <textarea name="description" id="description" rows="10" class="input-field" required>{{ old('description', $template->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end">
                <a href="{{ route('admin.ticket-templates.index') }}" class="btn-secondary mr-2">Cancel</a>
                <button type="submit" class="btn-primary">Update Template</button>
            </div>
        </form>
    </div>
</x-app-layout>
