<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Knowledge Base') }}
            </h2>
            @if(auth()->user()->isStaff() || auth()->user()->isAdmin())
                <a href="{{ route('knowledge-base.create') }}" class="btn-primary">Create Article</a>
            @endif
        </div>
    </x-slot>

    <div class="card mb-6">
        <form method="GET" action="{{ route('knowledge-base.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <input type="text" name="search" placeholder="Search articles..." class="input-field" value="{{ request('search') }}">
            <select name="category_id" class="input-field">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-secondary">Search</button>
        </form>
    </div>

    <div class="grid grid-cols-1 gap-6">
        @forelse($articles as $article)
            <div class="card hover:bg-gray-700 transition duration-150 ease-in-out">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-lg font-bold text-white">
                            <a href="{{ route('knowledge-base.show', $article) }}" class="hover:underline">
                                {{ $article->title }}
                            </a>
                        </h3>
                        <p class="text-sm text-gray-400 mt-1">
                            Category: {{ $article->category->name }} | Author: {{ $article->author->name }} | {{ $article->created_at->diffForHumans() }}
                        </p>
                        <p class="text-gray-300 mt-2">
                            {{ Str::limit($article->content, 150) }}
                        </p>
                    </div>
                    @if(auth()->user()->isStaff() || auth()->user()->isAdmin())
                        <div class="flex space-x-2">
                            <a href="{{ route('knowledge-base.edit', $article) }}" class="text-blue-400 hover:text-blue-300">Edit</a>
                            <form action="{{ route('knowledge-base.destroy', $article) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-300">Delete</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="card text-center text-gray-400">
                No articles found.
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $articles->links() }}
    </div>
</x-app-layout>
