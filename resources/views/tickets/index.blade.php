<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Tickets') }}
            </h2>
            <a href="{{ route('tickets.create') }}" class="btn-primary">Create Ticket</a>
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
                    <tr class="border-b border-gray-800 hover:bg-gray-800">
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
    </div>
</x-app-layout>
