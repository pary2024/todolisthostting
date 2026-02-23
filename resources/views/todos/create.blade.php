<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col gap-1">
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create Todo</h2>
      <p class="text-sm text-gray-500">Capture what matters now and keep moving.</p>
    </div>
  </x-slot>

  <div class="py-10">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
          <form action="{{ route('todos.store') }}" method="POST" class="space-y-6">
            @csrf

            @include('todos._form', ['todo' => null, 'users' => $users ?? collect()])

            <div class="flex items-center justify-end gap-2 pt-4 border-t border-gray-100">
              <a href="{{ route('todos.index') }}"
                 class="px-4 py-2 rounded-lg border border-gray-200 bg-gray-50 hover:bg-gray-100 text-sm font-semibold">
                Cancel
              </a>
              <button type="submit"
                      class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
                Save Todo
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</x-app-layout>