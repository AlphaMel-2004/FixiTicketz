<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ $article->title }}
        </h2>
    </x-slot>

    <div class="card">
        <div class="mb-4 text-sm text-gray-400">
            Category: {{ $article->category->name }} | Author: {{ $article->author->name }} | {{ $article->created_at->format('M d, Y H:i') }}
        </div>
        
        <div class="prose prose-invert max-w-none text-gray-300">
            {!! nl2br(e($article->content)) !!}
        </div>

        <div class="mt-6 border-t border-gray-700 pt-4">
            <a href="{{ route('knowledge-base.index') }}" class="text-blue-400 hover:text-blue-300">&larr; Back to Knowledge Base</a>
        </div>
    </div>
</x-app-layout>
