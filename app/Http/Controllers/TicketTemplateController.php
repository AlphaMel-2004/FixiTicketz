<?php

namespace App\Http\Controllers;

use App\Models\TicketTemplate;
use App\Models\TicketCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketTemplateController extends Controller
{
    public function index()
    {
        if (!Auth::user()->isStaff() && !Auth::user()->isAdmin()) {
             abort(403);
        }

        $templates = TicketTemplate::with('category')->latest()->paginate(10);
        return view('ticket-templates.index', compact('templates'));
    }

    public function create()
    {
        if (!Auth::user()->isStaff() && !Auth::user()->isAdmin()) {
             abort(403);
        }
        $categories = TicketCategory::all();
        return view('ticket-templates.create', compact('categories'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->isStaff() && !Auth::user()->isAdmin()) {
             abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'nullable|exists:ticket_categories,id',
            'priority' => 'nullable|in:low,medium,high,critical',
        ]);

        TicketTemplate::create($validated);

        return redirect()->route('admin.ticket-templates.index')->with('success', 'Template created successfully.');
    }

    public function edit(TicketTemplate $ticket_template)
    {
        if (!Auth::user()->isStaff() && !Auth::user()->isAdmin()) {
             abort(403);
        }
        $categories = TicketCategory::all();
        return view('ticket-templates.edit', ['template' => $ticket_template, 'categories' => $categories]);
    }

    public function update(Request $request, TicketTemplate $ticket_template)
    {
        if (!Auth::user()->isStaff() && !Auth::user()->isAdmin()) {
             abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'nullable|exists:ticket_categories,id',
            'priority' => 'nullable|in:low,medium,high,critical',
        ]);

        $ticket_template->update($validated);

        return redirect()->route('admin.ticket-templates.index')->with('success', 'Template updated successfully.');
    }

    public function destroy(TicketTemplate $ticket_template)
    {
        if (!Auth::user()->isStaff() && !Auth::user()->isAdmin()) {
             abort(403);
        }
        
        $ticket_template->delete();

        return redirect()->route('admin.ticket-templates.index')->with('success', 'Template deleted successfully.');
    }
}
