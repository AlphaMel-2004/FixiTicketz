<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Ticket #{{ $ticket->id }} - {{ $ticket->title }}
        </h2>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Ticket Details -->
        <div class="lg:col-span-2 space-y-6">
            <div class="card">
                <div class="flex justify-between mb-4">
                    <h3 class="text-xl font-bold text-white">Description</h3>
                    <span class="text-sm text-gray-500">{{ $ticket->created_at->format('M d, Y H:i') }}</span>
                </div>
                <p class="text-gray-300 whitespace-pre-wrap">{{ $ticket->description }}</p>
                
                @if($ticket->attachments)
                    <div class="mt-4 border-t border-gray-800 pt-4">
                        <h4 class="text-sm font-bold text-gray-400 mb-2">Attachments</h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach($ticket->attachments as $attachment)
                                <a href="{{ Storage::url($attachment) }}" target="_blank" class="text-blue-400 hover:text-blue-300 text-sm underline">
                                    {{ basename($attachment) }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Comments -->
            <div class="space-y-4">
                <h3 class="text-xl font-bold text-white">Comments</h3>
                @foreach($ticket->comments as $comment)
                    <div class="card">
                        <div class="flex justify-between mb-2">
                            <span class="font-bold text-white">{{ $comment->user->name }}</span>
                            <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-gray-300">{{ $comment->message }}</p>
                        @if($comment->attachments)
                            <div class="mt-2">
                                @foreach($comment->attachments as $attachment)
                                    <a href="{{ Storage::url($attachment) }}" target="_blank" class="text-blue-400 text-xs underline mr-2">
                                        {{ basename($attachment) }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach

                <!-- Add Comment -->
                <div class="card">
                    <form method="POST" action="{{ route('comments.store', $ticket) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-gray-400 text-sm font-bold mb-2">Add Comment</label>
                            <textarea name="message" class="input-field h-24" required></textarea>
                        </div>
                        <div class="mb-4">
                            <input type="file" name="attachments[]" class="input-field" multiple>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="btn-primary">Post Comment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="space-y-6">
            <div class="card">
                <h3 class="text-lg font-bold text-white mb-4">Ticket Info</h3>
                <div class="space-y-3">
                    <div>
                        <span class="text-gray-500 block text-xs uppercase">Status</span>
                        <span class="badge {{ $ticket->status == 'Resolved' ? 'bg-green-600' : ($ticket->status == 'Closed' ? 'bg-gray-600' : 'bg-yellow-500') }}">
                            {{ $ticket->status }}
                        </span>
                    </div>
                    <div>
                        <span class="text-gray-500 block text-xs uppercase">Priority</span>
                        <span class="badge {{ $ticket->priority == 'Critical' ? 'bg-red-600' : ($ticket->priority == 'High' ? 'bg-orange-500' : 'bg-blue-500') }}">
                            {{ $ticket->priority }}
                        </span>
                    </div>
                    <div>
                        <span class="text-gray-500 block text-xs uppercase">Category</span>
                        <span class="text-white">{{ $ticket->category->name }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block text-xs uppercase">Created By</span>
                        <span class="text-white">{{ $ticket->creator->name }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block text-xs uppercase">Assigned To</span>
                        <span class="text-white">{{ $ticket->assignee ? $ticket->assignee->name : 'Unassigned' }}</span>
                    </div>
                </div>

                <!-- Actions -->
                @if(auth()->user()->isAdmin() || (auth()->user()->isStaff() && $ticket->assigned_to == auth()->id()))
                    <div class="mt-6 pt-6 border-t border-gray-800">
                        <form method="POST" action="{{ route('tickets.update', $ticket) }}">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-4">
                                <label class="block text-gray-400 text-sm font-bold mb-2">Update Status</label>
                                <select name="status" class="input-field">
                                    <option value="Pending" {{ $ticket->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="In Progress" {{ $ticket->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="Resolved" {{ $ticket->status == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                                    <option value="Closed" {{ $ticket->status == 'Closed' ? 'selected' : '' }}>Closed</option>
                                </select>
                            </div>

                            @if(auth()->user()->isAdmin())
                                <div class="mb-4">
                                    <label class="block text-gray-400 text-sm font-bold mb-2">Assign To</label>
                                    <select name="assigned_to" class="input-field">
                                        <option value="">Unassigned</option>
                                        @foreach($staffUsers as $staff)
                                            <option value="{{ $staff->id }}" {{ $ticket->assigned_to == $staff->id ? 'selected' : '' }}>
                                                {{ $staff->name }} ({{ ucfirst($staff->role) }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <button type="submit" class="btn-secondary w-full">Update Ticket</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
