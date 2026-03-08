<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center justify-between">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Dashboard</h2>
    <div class="flex gap-2">
        <a href="{{ route('admin.todos.index') }}" class="px-3 py-2 rounded bg-indigo-600 text-white text-sm">Manage Todos</a>
        <a href="{{ route('admin.analytics') }}" class="px-3 py-2 rounded bg-gray-900 text-white text-sm">View Charts</a>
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

      <div class="bg-white rounded shadow p-4">
        <div class="flex items-center justify-between mb-3">
          <h3 class="font-bold">Recent Todos</h3>
          <a class="text-indigo-600 text-sm" href="{{ route('admin.todos.index') }}">View all</a>
        </div>

        <div class="overflow-auto">
          <table class="w-full text-sm">
            <thead class="text-left text-gray-500">
              <tr>
                <th class="py-2">Title</th>
                <th>User</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Created</th>
              </tr>
            </thead>
            <tbody>
              @foreach($recentTodos as $t)
                <tr class="border-t">
                  <td class="py-2 font-semibold">{{ $t->title }}</td>
                  <td>{{ $t->user?->email ?? '-' }}</td>
                  <td>{{ $t->is_completed ? 'Done' : 'Pending' }}</td>
                  <td>{{ $t->priority }}</td>
                  <td>{{ $t->created_at?->format('Y-m-d H:i') }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</x-app-layout>