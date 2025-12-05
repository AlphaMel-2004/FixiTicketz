<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\NewCommentPosted;

class CommentController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        $request->validate([
            'message' => 'required|string',
            'attachments.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $attachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('tickets', 'public');
                $attachments[] = $path;
            }
        }

        $comment = Comment::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'message' => $request->message,
            'attachments' => $attachments,
        ]);

        // Notify Creator and Assignee (if not the commenter)
        $recipients = collect([$ticket->creator, $ticket->assignee])
            ->filter()
            ->unique('id')
            ->reject(fn($user) => $user->id === Auth::id());

        foreach ($recipients as $recipient) {
            $recipient->notify(new NewCommentPosted($ticket, Auth::user()));
        }

        return redirect()->route('tickets.show', $ticket)->with('success', 'Comment added.');
    }
}
