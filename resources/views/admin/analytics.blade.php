<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Analytics</h2>
      <div class="flex gap-2">
        <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded bg-gray-200 text-gray-900 text-sm">Back</a>
        <a href="{{ route('admin.todos.index') }}" class="px-3 py-2 rounded bg-indigo-600 text-white text-sm">Manage Todos</a>
      </div>
    </div>
  </x-slot>

  <div class="py-10">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

      <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <div class="p-4 bg-white rounded shadow">Users <div class="text-2xl font-bold">{{ $totalUsers }}</div></div>
        <div class="p-4 bg-white rounded shadow">Todos <div class="text-2xl font-bold">{{ $totalTodos }}</div></div>
        <div class="p-4 bg-white rounded shadow">Completed <div class="text-2xl font-bold">{{ $completed }}</div></div>
        <div class="p-4 bg-white rounded shadow">Pending <div class="text-2xl font-bold">{{ $pending }}</div></div>
        <div class="p-4 bg-white rounded shadow">Tokens <div class="text-2xl font-bold">{{ $tokens }}</div></div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="bg-white rounded shadow p-4">
          <h3 class="font-bold mb-3">Todos (Last 14 Days)</h3>
          <canvas id="todosLineChart" height="120"></canvas>
        </div>

        <div class="bg-white rounded shadow p-4">
          <h3 class="font-bold mb-3">Completed vs Pending</h3>
          <canvas id="todosPieChart" height="120"></canvas>
        </div>

        <div class="bg-white rounded shadow p-4 lg:col-span-2">
          <h3 class="font-bold mb-3">Top Users (by todos)</h3>
          <canvas id="topUsersBarChart" height="110"></canvas>
        </div>
      </div>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <script>
    const chartDays = @json($chartDays ?? []);
    const createdSeries = @json($createdSeries ?? []);
    const doneSeries = @json($doneSeries ?? []);

    const completed = {{ (int) ($completed ?? 0) }};
    const pending = {{ (int) ($pending ?? 0) }};

    const topUserLabels = @json($topUserLabels ?? []);
    const topUserTotals = @json($topUserTotals ?? []);

    new Chart(document.getElementById('todosLineChart'), {
      type: 'line',
      data: {
        labels: chartDays,
        datasets: [
          { label: 'Created', data: createdSeries, tension: 0.35 },
          { label: 'Completed', data: doneSeries, tension: 0.35 }
        ]
      },
      options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: { x: { grid: { display: false } } }
      }
    });

    new Chart(document.getElementById('todosPieChart'), {
      type: 'doughnut',
      data: {
        labels: ['Completed', 'Pending'],
        datasets: [{ data: [completed, pending] }]
      },
      options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });

    new Chart(document.getElementById('topUsersBarChart'), {
      type: 'bar',
      data: {
        labels: topUserLabels,
        datasets: [{ label: 'Todos', data: topUserTotals }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { x: { grid: { display: false } } }
      }
    });
  </script>
</x-app-layout>