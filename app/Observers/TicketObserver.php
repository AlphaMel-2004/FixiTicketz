<?php

namespace App\Observers;

use App\Models\Ticket;
use App\Models\TicketAuditLog;
use Illuminate\Support\Facades\Auth;

class TicketObserver
{
    /**
     * Handle the Ticket "creating" event.
     */
    public function creating(Ticket $ticket): void
    {
        if (!$ticket->sla_resolution_due_at) {
            $this->calculateSla($ticket);
        }
    }

    /**
     * Handle the Ticket "updating" event.
     */
    public function updating(Ticket $ticket): void
    {
        if ($ticket->isDirty('priority')) {
            $this->calculateSla($ticket);
        }
    }

    protected function calculateSla(Ticket $ticket): void
    {
        $hours = match ($ticket->priority) {
            'Critical' => 4,
            'High' => 24,
            'Medium' => 48,
            'Low' => 72,
            default => 48,
        };

        $ticket->sla_resolution_due_at = now()->addHours($hours);
        // Also set response due date (e.g. 1 hour for critical, 4 for high, etc.)
        $responseHours = match ($ticket->priority) {
            'Critical' => 1,
            'High' => 4,
            'Medium' => 8,
            'Low' => 24,
            default => 24,
        };
        $ticket->sla_response_due_at = now()->addHours($responseHours);
    }

    /**
     * Handle the Ticket "created" event.
     */
    public function created(Ticket $ticket): void
    {
        TicketAuditLog::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'action' => 'created',
            'new_value' => json_encode($ticket->getAttributes()),
        ]);
    }

    /**
     * Handle the Ticket "updated" event.
     */
    public function updated(Ticket $ticket): void
    {
        $changes = $ticket->getChanges();
        $original = $ticket->getOriginal();

        foreach ($changes as $key => $value) {
            if ($key === 'updated_at') continue;

            TicketAuditLog::create([
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id(),
                'action' => 'updated_' . $key,
                'old_value' => $original[$key] ?? null,
                'new_value' => $value,
            ]);
        }
    }

    /**
     * Handle the Ticket "deleted" event.
     */
    public function deleted(Ticket $ticket): void
    {
        //
    }

    /**
     * Handle the Ticket "restored" event.
     */
    public function restored(Ticket $ticket): void
    {
        //
    }

    /**
     * Handle the Ticket "force deleted" event.
     */
    public function forceDeleted(Ticket $ticket): void
    {
        //
    }
}
