<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="card">
            <h3 class="text-lg font-semibold text-gray-400">Total Tickets</h3>
            <p class="text-3xl font-bold text-white">{{ $totalTickets }}</p>
        </div>
        <div class="card">
            <h3 class="text-lg font-semibold text-gray-400">Pending</h3>
            <p class="text-3xl font-bold text-yellow-500">{{ $pendingTickets }}</p>
        </div>
        <div class="card">
            <h3 class="text-lg font-semibold text-gray-400">In Progress</h3>
            <p class="text-3xl font-bold text-blue-500">{{ $inProgressTickets }}</p>
        </div>
        <div class="card">
            <h3 class="text-lg font-semibold text-gray-400">Resolved</h3>
            <p class="text-3xl font-bold text-green-500">{{ $resolvedTickets }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="card">
            <h3 class="text-xl font-bold text-white mb-4">Recent Activity</h3>
            <ul>
                @foreach($recentTickets as $ticket)
                    <li class="border-b border-gray-800 py-2">
                        <a href="{{ route('tickets.show', $ticket) }}" class="text-blue-400 hover:text-blue-300">
                            #{{ $ticket->id }} - {{ $ticket->title }}
                        </a>
                        <span class="text-xs text-gray-500 block">{{ $ticket->created_at->diffForHumans() }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="card">
            <h3 class="text-xl font-bold text-white mb-4">Ticket Status</h3>
            <canvas id="ticketChart"></canvas>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('ticketChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: @json($chartData['labels']),
                datasets: [{
                    data: @json($chartData['data']),
                    backgroundColor: ['#eab308', '#3b82f6', '#22c55e', '#6b7280'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#9ca3af' }
                    }
                }
            }
        });
    </script>
</x-app-layout>
