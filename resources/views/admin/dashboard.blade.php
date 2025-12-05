<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="card">
            <h3 class="text-lg font-semibold text-gray-400">Total Users</h3>
            <p class="text-3xl font-bold text-white">{{ $totalUsers }}</p>
        </div>
        <div class="card">
            <h3 class="text-lg font-semibold text-gray-400">Total Categories</h3>
            <p class="text-3xl font-bold text-white">{{ $totalCategories }}</p>
        </div>
        <div class="card">
            <h3 class="text-lg font-semibold text-gray-400">Total Tickets</h3>
            <p class="text-3xl font-bold text-white">{{ $totalTickets }}</p>
        </div>
        <div class="card border-l-4 border-red-500">
            <h3 class="text-lg font-semibold text-gray-400">SLA Breached</h3>
            <p class="text-3xl font-bold text-red-500">{{ $slaBreachedTickets }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="card">
            <h3 class="text-xl font-bold text-white mb-4">System Overview</h3>
            <canvas id="adminChart"></canvas>
        </div>
        <div class="card">
            <h3 class="text-xl font-bold text-white mb-4">Recent Tickets</h3>
            <ul>
                @foreach($recentTickets as $ticket)
                    <li class="border-b border-gray-800 py-2">
                        <div class="flex justify-between">
                            <a href="{{ route('tickets.show', $ticket) }}" class="text-blue-400 hover:text-blue-300">
                                #{{ $ticket->id }} - {{ $ticket->title }}
                            </a>
                            <span class="badge bg-gray-700 text-white">{{ $ticket->status }}</span>
                        </div>
                        <span class="text-xs text-gray-500 block">By {{ $ticket->creator->name }} - {{ $ticket->created_at->diffForHumans() }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('adminChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartData['labels']),
                datasets: [{
                    label: 'Tickets',
                    data: @json($chartData['data']),
                    backgroundColor: ['#eab308', '#3b82f6', '#22c55e', '#6b7280'],
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { labels: { color: '#9ca3af' } }
                },
                scales: {
                    y: { ticks: { color: '#9ca3af' }, grid: { color: '#374151' } },
                    x: { ticks: { color: '#9ca3af' }, grid: { color: '#374151' } }
                }
            }
        });
    </script>
</x-app-layout>
