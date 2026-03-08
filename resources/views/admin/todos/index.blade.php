<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Todos (All Users)</h2>
      <a href="{{ route('admin.dashboard') }}" class="text-sm text-indigo-600">Back</a>
    </div>
  </x-slot>

  <div class="py-10">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

      @if(session('success')) <div class="p-3 bg-green-100 rounded">{{ session('success') }}</div> @endif

      <form class="flex gap-2 flex-wrap">
        <input name="q" value="{{ $q }}" class="border rounded px-3 py-2 flex-1 min-w-[220px]" placeholder="Search title/description">
        <select name="status" class="border rounded px-3 py-2">
          <option value="">All</option>
          <option value="pending" @selected($status==='pending')>Pending</option>
          <option value="done" @selected($status==='done')>Done</option>
        </select>
        <button class="px-4 py-2 bg-gray-900 text-white rounded">Filter</button>
      </form>

      <div class="bg-white rounded shadow p-4 overflow-auto">
        <table class="w-full text-sm">
          <thead class="text-left text-gray-500">
            <tr>
              <th class="py-2">Title</th>
              <th>User</th>
              <th>Status</th>
              <th>Priority</th>
              <th>Due</th>
              <th class="text-right">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($todos as $t)
              <tr class="border-t">
                <td class="py-2 font-semibold">{{ $t->title }}</td>
                <td>{{ $t->user?->email ?? '-' }}</td>
                <td>{{ $t->is_completed ? 'Done' : 'Pending' }}</td>
                <td>{{ $t->priority }}</td>
                <td>{{ $t->due_at ? \Carbon\Carbon::parse($t->due_at)->format('Y-m-d H:i') : '-' }}</td>
                <td class="text-right flex justify-end gap-2 py-2">
                  <form method="POST" action="{{ route('admin.todos.toggle', $t) }}">
                    @csrf
                    @method('PATCH')
                    <button class="px-3 py-1 rounded border">Toggle</button>
                  </form>

                  <form method="POST" action="{{ route('admin.todos.destroy', $t) }}"
                        onsubmit="return confirm('Delete this todo?')">
                    @csrf
                    @method('DELETE')
                    <button class="px-3 py-1 rounded border border-red-300 text-red-600">Delete</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>

        <div class="mt-4">{{ $todos->links() }}</div>
      </div>

    </div>
  </div>
</x-app-layout>