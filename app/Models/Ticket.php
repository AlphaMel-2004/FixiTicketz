<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'category_id',
        'priority',
        'status',
        'created_by',
        'assigned_to',
        'attachments',
        'sla_response_due_at',
        'sla_resolution_due_at',
        'resolved_at',
        'is_overdue',
        'is_escalated',
        'scheduled_at',
    ];

    protected $casts = [
        'attachments' => 'array',
        'sla_response_due_at' => 'datetime',
        'sla_resolution_due_at' => 'datetime',
        'resolved_at' => 'datetime',
        'scheduled_at' => 'datetime',
        'is_overdue' => 'boolean',
        'is_escalated' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function category()
    {
        return $this->belongsTo(TicketCategory::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(TicketAuditLog::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'ticket_tags');
    }
}
