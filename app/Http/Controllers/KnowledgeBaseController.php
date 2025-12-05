<?php

namespace App\Http\Controllers;

use App\Models\KnowledgeBaseArticle;
use App\Models\TicketCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KnowledgeBaseController extends Controller
{
    public function index(Request $request)
    {
        $query = KnowledgeBaseArticle::with('category', 'author');

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
        }

        if ($request->has('category_id')) {
            $query->where('category_id', $request->get('category_id'));
        }

        $articles = $query->latest()->paginate(10);
        $categories = TicketCategory::all();

        return view('knowledge-base.index', compact('articles', 'categories'));
    }

    public function create()
    {
        if (!Auth::user()->isStaff() && !Auth::user()->isAdmin()) {
             abort(403);
        }
        
        $categories = TicketCategory::all();
        return view('knowledge-base.create', compact('categories'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->isStaff() && !Auth::user()->isAdmin()) {
             abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:ticket_categories,id',
        ]);

        $validated['author_id'] = Auth::id();

        KnowledgeBaseArticle::create($validated);

        return redirect()->route('knowledge-base.index')->with('success', 'Article created successfully.');
    }

    public function show(KnowledgeBaseArticle $knowledge_base)
    {
        return view('knowledge-base.show', ['article' => $knowledge_base]);
    }

    public function edit(KnowledgeBaseArticle $knowledge_base)
    {
        if (!Auth::user()->isStaff() && !Auth::user()->isAdmin()) {
             abort(403);
        }
        $categories = TicketCategory::all();
        return view('knowledge-base.edit', ['article' => $knowledge_base, 'categories' => $categories]);
    }

    public function update(Request $request, KnowledgeBaseArticle $knowledge_base)
    {
        if (!Auth::user()->isStaff() && !Auth::user()->isAdmin()) {
             abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:ticket_categories,id',
        ]);

        $knowledge_base->update($validated);

        return redirect()->route('knowledge-base.index')->with('success', 'Article updated successfully.');
    }

    public function destroy(KnowledgeBaseArticle $knowledge_base)
    {
        if (!Auth::user()->isStaff() && !Auth::user()->isAdmin()) {
             abort(403);
        }
        
        $knowledge_base->delete();

        return redirect()->route('knowledge-base.index')->with('success', 'Article deleted successfully.');
    }
}
