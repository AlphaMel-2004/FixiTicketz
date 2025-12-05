<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\User;
use App\Models\TicketCategory;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $query = Ticket::query();

        if ($user->isStaff()) {
            $query->where(function($q) use ($user) {
                $q->where('created_by', $user->id)
                  ->orWhere('assigned_to', $user->id);
            });
        } elseif ($user->isUser()) {
            $query->where('created_by', $user->id);
        }

        $totalTickets = (clone $query)->count();
        $pendingTickets = (clone $query)->where('status', 'Pending')->count();
        $inProgressTickets = (clone $query)->where('status', 'In Progress')->count();
        $resolvedTickets = (clone $query)->where('status', 'Resolved')->count();
        
        $recentTickets = (clone $query)->latest()->take(5)->get();

        // Chart data (e.g., tickets by status)
        $chartData = [
            'labels' => ['Pending', 'In Progress', 'Resolved', 'Closed'],
            'data' => [
                $pendingTickets,
                $inProgressTickets,
                $resolvedTickets,
                (clone $query)->where('status', 'Closed')->count()
            ]
        ];

        return view('dashboard', compact('totalTickets', 'pendingTickets', 'inProgressTickets', 'resolvedTickets', 'recentTickets', 'chartData'));
    }

    public function adminIndex()
    {
        $totalTickets = Ticket::count();
        $pendingTickets = Ticket::where('status', 'Pending')->count();
        $inProgressTickets = Ticket::where('status', 'In Progress')->count();
        $resolvedTickets = Ticket::where('status', 'Resolved')->count();
        $closedTickets = Ticket::where('status', 'Closed')->count();
        
        $slaBreachedTickets = Ticket::where('sla_resolution_due_at', '<', now())
                                    ->whereNotIn('status', ['Resolved', 'Closed'])
                                    ->count();

        $recentTickets = Ticket::latest()->take(5)->get();
        $totalUsers = User::count();
        $totalCategories = TicketCategory::count();

        $chartData = [
            'labels' => ['Pending', 'In Progress', 'Resolved', 'Closed'],
            'data' => [$pendingTickets, $inProgressTickets, $resolvedTickets, $closedTickets]
        ];

        return view('admin.dashboard', compact('totalTickets', 'pendingTickets', 'inProgressTickets', 'resolvedTickets', 'recentTickets', 'chartData', 'totalUsers', 'totalCategories', 'slaBreachedTickets'));
    }
}
