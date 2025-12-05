<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Create Ticket') }}
        </h2>
    </x-slot>

    <div class="card max-w-2xl mx-auto">
        <form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-bold mb-2">Title</label>
                <input type="text" name="title" class="input-field" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-bold mb-2">Category</label>
                <select name="category_id" class="input-field" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-bold mb-2">Priority</label>
                <select name="priority" class="input-field" required>
                    <option value="Low">Low</option>
                    <option value="Medium">Medium</option>
                    <option value="High">High</option>
                    <option value="Critical">Critical</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-bold mb-2">Description</label>
                <textarea name="description" class="input-field h-32" required></textarea>
            </div>
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-bold mb-2">Attachments</label>
                <input type="file" name="attachments[]" class="input-field" multiple>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="btn-primary">Submit Ticket</button>
            </div>
        </form>
    </div>
</x-app-layout>
