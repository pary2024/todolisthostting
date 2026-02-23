<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col gap-1">
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Todo List</h2>
      <p class="text-sm text-gray-500">A clean place to plan, update, and finish your daily tasks.</p>
    </div>
  </x-slot>

  <div class="py-10">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">

          {{-- Top toolbar --}}
          <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div class="text-sm text-gray-700 font-semibold">
              {{ $todos->total() }} {{ \Illuminate\Support\Str::plural('task', $todos->total()) }}
            </div>

            <div class="flex flex-col gap-3 md:flex-row md:items-center">
              <form method="GET" action="{{ route('todos.index') }}" class="flex flex-col md:flex-row gap-2">
                <input
                  type="text"
                  name="q"
                  value="{{ request('q') }}"
                  placeholder="Search title/description..."
                  class="w-full md:w-72 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                />

                @if(auth()->user()->is_admin ?? false)
                  <select
                    name="user_id"
                    class="w-full md:w-56 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                  >
                    <option value="">All Users</option>
                    @foreach(($users ?? collect()) as $u)
                      <option value="{{ $u->id }}" @selected((int)request('user_id') === (int)$u->id)>
                        {{ $u->name ?: $u->email }}
                      </option>
                    @endforeach
                  </select>
                @endif

                <button type="submit"
                        class="px-4 py-2 rounded-lg border border-gray-200 bg-gray-50 hover:bg-gray-100 text-sm font-semibold">
                  Search
                </button>
              </form>

              <a href="{{ route('todos.create') }}"
                 class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
                + Add Task
              </a>
            </div>
          </div>

          {{-- Content --}}
          <div class="mt-6">
            @if ($todos->count() === 0)
              <div class="rounded-xl border border-dashed border-gray-200 bg-gray-50 p-8 text-center">
                <div class="text-gray-700 font-semibold">No tasks yet</div>
                <div class="text-sm text-gray-500 mt-1">Add your first one and start building momentum.</div>
              </div>
            @else
              <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                @foreach ($todos as $todo)
                  @php
                    $due = $todo->due_at ? \Illuminate\Support\Carbon::parse($todo->due_at) : null;

                    $priority = (int) ($todo->priority ?? 2);
                    $priorityText = match($priority){
                      1 => 'Low', 2 => 'Medium', 3 => 'High', default => 'Medium'
                    };

                    $priorityClass = match($priority){
                      1 => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                      2 => 'bg-amber-50 text-amber-700 border-amber-200',
                      3 => 'bg-rose-50 text-rose-700 border-rose-200',
                      default => 'bg-amber-50 text-amber-700 border-amber-200',
                    };
                  @endphp

                  <article class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <h3 class="text-base font-extrabold text-gray-900 truncate">{{ $todo->title }}</h3>

                    <div class="mt-2 flex flex-wrap items-center gap-2">
                      <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border {{ $priorityClass }}">
                        {{ $priorityText }}
                      </span>

                      @if($todo->is_completed)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border bg-emerald-50 text-emerald-700 border-emerald-200">
                          Completed
                        </span>
                      @else
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border bg-gray-50 text-gray-700 border-gray-200">
                          In progress
                        </span>
                      @endif
                    </div>

                    @if(auth()->user()->is_admin ?? false)
                      <div class="mt-2 text-xs text-gray-500">
                        Assigned to: <span class="font-semibold">{{ $todo->user->name ?? $todo->user->email ?? 'N/A' }}</span>
                      </div>
                    @endif

                    @if ($todo->description)
                      <p class="mt-3 text-sm text-gray-600 line-clamp-3">{{ $todo->description }}</p>
                    @endif

                    <div class="mt-4 text-xs text-gray-500">
                      Created {{ $todo->created_at->diffForHumans() }}
                      @if ($due) • Due {{ $due->format('M d, Y') }} @endif
                    </div>

                    <div class="mt-5 flex flex-wrap gap-2">
                      <form action="{{ route('todos.toggle', $todo) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                          class="px-3 py-2 rounded-lg border border-gray-200 bg-gray-50 hover:bg-gray-100 text-sm font-semibold">
                          {{ $todo->is_completed ? 'Undo' : 'Done' }}
                        </button>
                      </form>

                      <a href="{{ route('todos.edit', $todo) }}"
                         class="px-3 py-2 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 text-sm font-semibold">
                        Edit
                      </a>

                      <form action="{{ route('todos.destroy', $todo) }}" method="POST"
                            onsubmit="return confirm('Delete this todo?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                          class="px-3 py-2 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-sm font-semibold">
                          Delete
                        </button>
                      </form>
                    </div>
                  </article>
                @endforeach
              </div>

              <div class="mt-6">
                {{ $todos->links() }}
              </div>
            @endif
          </div>

        </div>
      </div>
    </div>
  </div>
</x-app-layout>