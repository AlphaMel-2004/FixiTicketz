<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Tickets') }}
            </h2>
            <button x-data="" x-on:click="$dispatch('open-modal', 'create-ticket')" class="btn-primary">
                Create Ticket
            </button>
        </div>
    </x-slot>

    <div class="card mb-6">
        <form method="GET" action="{{ route('tickets.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <select name="status" class="input-field">
                <option value="">All Status</option>
                <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="In Progress" {{ request('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                <option value="Resolved" {{ request('status') == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                <option value="Closed" {{ request('status') == 'Closed' ? 'selected' : '' }}>Closed</option>
            </select>
            <select name="priority" class="input-field">
                <option value="">All Priority</option>
                <option value="Low" {{ request('priority') == 'Low' ? 'selected' : '' }}>Low</option>
                <option value="Medium" {{ request('priority') == 'Medium' ? 'selected' : '' }}>Medium</option>
                <option value="High" {{ request('priority') == 'High' ? 'selected' : '' }}>High</option>
                <option value="Critical" {{ request('priority') == 'Critical' ? 'selected' : '' }}>Critical</option>
            </select>
            <select name="category" class="input-field">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
            <select name="sort" class="input-field">
                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                <option value="priority" {{ request('sort') == 'priority' ? 'selected' : '' }}>Priority</option>
            </select>
            <button type="submit" class="btn-secondary">Filter</button>
        </form>
    </div>

    <div class="card overflow-x-auto">
        <table class="w-full text-left text-gray-300">
            <thead class="text-xs text-gray-400 uppercase bg-gray-800">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Title</th>
                    <th class="px-6 py-3">Category</th>
                    <th class="px-6 py-3">Priority</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Assigned To</th>
                    <th class="px-6 py-3">Created At</th>
                    <th class="px-6 py-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tickets as $ticket)
                    <tr class="border-b border-gray-800 hover:bg-gray-800 transition-colors">
                        <td class="px-6 py-4">{{ $ticket->id }}</td>
                        <td class="px-6 py-4 font-medium text-white">{{ $ticket->title }}</td>
                        <td class="px-6 py-4">{{ $ticket->category->name }}</td>
                        <td class="px-6 py-4">
                            <span class="badge {{ $ticket->priority == 'Critical' ? 'bg-red-600' : ($ticket->priority == 'High' ? 'bg-orange-500' : 'bg-blue-500') }}">
                                {{ $ticket->priority }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="badge {{ $ticket->status == 'Resolved' ? 'bg-green-600' : ($ticket->status == 'Closed' ? 'bg-gray-600' : 'bg-yellow-500') }}">
                                {{ $ticket->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4">{{ $ticket->assignee ? $ticket->assignee->name : 'Unassigned' }}</td>
                        <td class="px-6 py-4">{{ $ticket->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('tickets.show', $ticket) }}" class="text-blue-400 hover:text-blue-300">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">
            {{ $tickets->links() }}
        </div>

        <!-- Create Ticket Modal -->
        <x-modal name="create-ticket" :show="$errors->any()" focusable>
            <div class="p-6">
                <h2 class="text-lg font-medium text-white mb-4">Create Ticket</h2>
                <form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-400 text-sm font-bold mb-2">Title</label>
                        <input type="text" name="title" class="input-field" required value="{{ old('title') }}">
                        @error('title') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-400 text-sm font-bold mb-2">Category</label>
                        <select name="category_id" class="input-field" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-400 text-sm font-bold mb-2">Priority</label>
                        <select name="priority" class="input-field" required>
                            <option value="Low" {{ old('priority') == 'Low' ? 'selected' : '' }}>Low</option>
                            <option value="Medium" {{ old('priority') == 'Medium' ? 'selected' : '' }}>Medium</option>
                            <option value="High" {{ old('priority') == 'High' ? 'selected' : '' }}>High</option>
                            <option value="Critical" {{ old('priority') == 'Critical' ? 'selected' : '' }}>Critical</option>
                        </select>
                        @error('priority') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-400 text-sm font-bold mb-2">Description</label>
                        <textarea name="description" class="input-field h-32" required>{{ old('description') }}</textarea>
                        @error('description') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-400 text-sm font-bold mb-2">Attachments</label>
                        <input type="file" name="attachments[]" class="input-field" multiple>
                        @error('attachments.*') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" x-on:click="$dispatch('close-modal', 'create-ticket')" class="btn-secondary">Cancel</button>
                        <button type="submit" class="btn-primary">Submit Ticket</button>
                    </div>
                </form>
            </div>
        </x-modal>
    </div>
</x-app-layout>
