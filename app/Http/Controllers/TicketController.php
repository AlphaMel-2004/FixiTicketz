<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Notifications\TicketCreated;
use App\Notifications\TicketAssigned;
use App\Notifications\TicketStatusUpdated;
use Illuminate\Support\Facades\Notification;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Ticket::with(['category', 'assignee', 'creator']);

        // Role filtering
        if ($user->isStaff()) {
            $query->where(function($q) use ($user) {
                $q->where('created_by', $user->id)
                  ->orWhere('assigned_to', $user->id);
            });
        } elseif ($user->isUser()) {
            $query->where('created_by', $user->id);
        }

        // Filters
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        if ($request->has('priority') && $request->priority) {
            $query->where('priority', $request->priority);
        }
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        // Sorting
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'oldest':
                    $query->oldest();
                    break;
                case 'priority':
                    $query->orderByRaw("FIELD(priority, 'Critical', 'High', 'Medium', 'Low')");
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }

        $tickets = $query->paginate(10);
        $categories = TicketCategory::all();

        return view('tickets.index', compact('tickets', 'categories'));
    }

    public function create()
    {
        $categories = TicketCategory::all();
        return view('tickets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:ticket_categories,id',
            'priority' => 'required|in:Low,Medium,High,Critical',
            'attachments.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $attachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('tickets', 'public');
                $attachments[] = $path;
            }
        }

        $ticket = Ticket::create([
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'priority' => $request->priority,
            'status' => 'Pending',
            'created_by' => Auth::id(),
            'attachments' => $attachments,
        ]);

        // Notify Admins
        $admins = User::where('role', 'admin')->get();
        Notification::send($admins, new TicketCreated($ticket));

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket created successfully.');
    }

    public function show(Ticket $ticket)
    {
        $this->authorizeView($ticket);
        $ticket->load(['comments' => function($query) {
            if (!Auth::user()->isStaff() && !Auth::user()->isAdmin()) {
                $query->where('is_internal', false);
            }
            $query->with('user');
        }, 'creator', 'assignee', 'category', 'auditLogs.user']);
        
        $staffUsers = User::whereIn('role', ['admin', 'staff'])->get();

        return view('tickets.show', compact('ticket', 'staffUsers'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $this->authorizeUpdate($ticket);

        $request->validate([
            'status' => 'sometimes|in:Pending,In Progress,Resolved,Closed',
            'assigned_to' => 'sometimes|nullable|exists:users,id',
        ]);

        $oldStatus = $ticket->status;

        if ($request->has('status')) {
            $ticket->status = $request->status;
        }

        if ($request->has('assigned_to') && Auth::user()->isAdmin()) {
            $ticket->assigned_to = $request->assigned_to;
        }

        $ticket->save();

        if ($request->has('status') && $ticket->status !== $oldStatus) {
            $ticket->creator->notify(new TicketStatusUpdated($ticket, $oldStatus));
            if ($ticket->assignee) {
                $ticket->assignee->notify(new TicketStatusUpdated($ticket, $oldStatus));
            }
        }

        if ($request->has('assigned_to') && $ticket->assigned_to) {
            $ticket->assignee->notify(new TicketAssigned($ticket));
        }

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket updated successfully.');
    }

    public function destroy(Ticket $ticket)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Ticket deleted.');
    }

    private function authorizeView(Ticket $ticket)
    {
        $user = Auth::user();
        if ($user->isAdmin()) return;
        if ($user->isStaff() && ($ticket->created_by === $user->id || $ticket->assigned_to === $user->id)) return;
        if ($user->isUser() && $ticket->created_by === $user->id) return;
        
        abort(403);
    }

    private function authorizeUpdate(Ticket $ticket)
    {
        $user = Auth::user();
        if ($user->isAdmin()) return;
        if ($user->isStaff() && $ticket->assigned_to === $user->id) return;
        
        abort(403);
    }
}
