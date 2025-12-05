<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Ticket Templates') }}
            </h2>
            <a href="{{ route('admin.ticket-templates.create') }}" class="btn-primary">Create Template</a>
        </div>
    </x-slot>

    <div class="card overflow-x-auto">
        <table class="w-full text-left text-gray-300">
            <thead class="text-xs text-gray-400 uppercase bg-gray-800">
                <tr>
                    <th class="px-6 py-3">Title</th>
                    <th class="px-6 py-3">Category</th>
                    <th class="px-6 py-3">Priority</th>
                    <th class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($templates as $template)
                    <tr class="bg-gray-700 border-b border-gray-600 hover:bg-gray-600">
                        <td class="px-6 py-4 font-medium text-white">
                            {{ $template->title }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $template->category ? $template->category->name : 'N/A' }}
                        </td>
                        <td class="px-6 py-4">
                            {{ ucfirst($template->priority) ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.ticket-templates.edit', $template) }}" class="text-blue-400 hover:text-blue-300 mr-2">Edit</a>
                            <form action="{{ route('admin.ticket-templates.destroy', $template) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-300">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-400">No templates found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $templates->links() }}
    </div>
</x-app-layout>
