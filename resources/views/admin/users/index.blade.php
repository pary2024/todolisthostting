<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Users</h2>
      <a href="{{ route('admin.dashboard') }}" class="text-sm text-indigo-600">Back</a>
    </div>
  </x-slot>

  <div class="py-10">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

      @if(session('success')) <div class="p-3 bg-green-100 rounded">{{ session('success') }}</div> @endif
      @if(session('error')) <div class="p-3 bg-red-100 rounded">{{ session('error') }}</div> @endif

      <form class="flex gap-2">
        <input name="q" value="{{ $q }}" class="border rounded px-3 py-2 w-full" placeholder="Search name/email/phone">
        <button class="px-4 py-2 bg-gray-900 text-white rounded">Search</button>
      </form>

      <div class="bg-white rounded shadow p-4 overflow-auto">
        <table class="w-full text-sm">
          <thead class="text-left text-gray-500">
            <tr>
              <th class="py-2">Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Admin</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            @foreach($users as $u)
              <tr class="border-t">
                <td class="py-2 font-semibold">{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->phone }}</td>
                <td>{{ $u->is_admin ? 'Yes' : 'No' }}</td>
                <td class="text-right">
                  <form method="POST" action="{{ route('admin.users.toggle_admin', $u) }}">
                    @csrf
                    @method('PATCH')
                    <button class="px-3 py-1 rounded border">
                      Toggle Admin
                    </button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>

        <div class="mt-4">{{ $users->links() }}</div>
      </div>

    </div>
  </div>
</x-app-layout>