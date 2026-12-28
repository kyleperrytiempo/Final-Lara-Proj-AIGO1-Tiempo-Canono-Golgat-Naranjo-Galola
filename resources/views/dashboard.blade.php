<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">

        @if (session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
            <div class="stat-card bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-sm text-gray-500">Members</p>
                <p class="text-3xl font-bold" data-count="{{ $memberCount }}">0</p>
            </div>
            <div class="stat-card bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-sm text-gray-500">Events</p>
                <p class="text-3xl font-bold" data-count="{{ $eventCount }}">0</p>
            </div>
            <div class="stat-card bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-sm text-gray-500">Attendance</p>
                <p class="text-3xl font-bold" data-count="{{ $attendanceCount }}">0</p>
            </div>
            <div class="stat-card bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-sm text-gray-500">Evaluations</p>
                <p class="text-3xl font-bold" data-count="{{ $evaluationCount }}">0</p>
            </div>
            <div class="stat-card bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-sm text-gray-500">Users</p>
                <p class="text-3xl font-bold" data-count="{{ $userCount }}">0</p>
            </div>
        </div>

        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <p class="text-sm text-gray-500 mb-4">Attendance per month</p>
            <canvas id="mainChart" height="100"></canvas>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('mainChart'), {
            type: 'bar',
            data: {
                labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
                datasets: [{
                    label: 'Attendance per month',
                    data: @json(array_values($monthlyData)),
                    backgroundColor: '#ef4444',
                }]
            },
            options: { scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
        });

        document.querySelectorAll('[data-count]').forEach(el => {
            const target = +el.dataset.count;
            let current = 0;
            const step = Math.max(1, Math.ceil(target / 40));
            const timer = setInterval(() => {
                current += step;
                if (current >= target) { current = target; clearInterval(timer); }
                el.textContent = current;
            }, 25);
        });
    </script>
</x-app-layout>

<script>
    document.querySelectorAll('[data-count]').forEach(el => {
        const target = +el.dataset.count;
        let current = 0;
        const step = Math.max(1, Math.ceil(target / 40));
        const timer = setInterval(() => {
            current += step;
            if (current >= target) { current = target; clearInterval(timer); }
            el.textContent = current;
        }, 25);
    });
</script>