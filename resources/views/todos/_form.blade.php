@php
  $todo = $todo ?? null;

  $titleValue = old('title', $todo->title ?? '');
  $descValue  = old('description', $todo->description ?? '');
  $prioValue  = (int) old('priority', $todo->priority ?? 2);

  $dueRaw = old('due_at');
  if ($dueRaw === null) {
    $dueRaw = $todo?->due_at
      ? \Illuminate\Support\Carbon::parse($todo->due_at)->format('Y-m-d\TH:i')
      : '';
  }

  $isAdmin = (bool) (auth()->user()->is_admin ?? false);
  $users = $users ?? collect();
  $selectedUserId = (int) old('user_id', $todo->user_id ?? auth()->id());
@endphp

@if ($errors->any())
  <div class="rounded-xl border border-rose-200 bg-rose-50 p-4">
    <div class="font-extrabold text-rose-800">Please fix the following</div>
    <ul class="mt-2 list-disc pl-5 text-sm text-rose-700 space-y-1">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

  {{-- Assign To (Admin only) --}}
  @if($isAdmin && $users->count())
    <div class="md:col-span-2">
      <label class="block text-sm font-extrabold text-gray-800 mb-1" for="user_id">Assign To</label>
      <select
        id="user_id"
        name="user_id"
        class="w-full rounded-xl border-gray-300 px-3 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('user_id') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @enderror"
      >
        @foreach($users as $u)
          <option value="{{ $u->id }}" @selected($selectedUserId === (int)$u->id)>
            {{ $u->name ?: $u->email }}
          </option>
        @endforeach
      </select>
      @error('user_id')
        <div class="mt-2 text-sm font-semibold text-rose-700">{{ $message }}</div>
      @enderror
      <div class="mt-1 text-xs text-gray-500">Admin can assign tasks to any user.</div>
    </div>
  @endif

  {{-- Title --}}
  <div class="md:col-span-2">
    <label class="block text-sm font-extrabold text-gray-800 mb-1" for="title">
      Title <span class="text-rose-600">*</span>
    </label>

    <div class="relative">
      <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">✍️</span>
      <input
        id="title"
        name="title"
        type="text"
        value="{{ $titleValue }}"
        required
        maxlength="120"
        autocomplete="off"
        placeholder="e.g., Cleaning"
        class="w-full rounded-xl border-gray-300 pl-10 pr-3 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('title') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @enderror"
      >
    </div>

    @error('title')
      <div class="mt-2 text-sm font-semibold text-rose-700">{{ $message }}</div>
    @enderror
    <div class="mt-1 text-xs text-gray-500">Short and clear (max 120 characters).</div>
  </div>

  {{-- Priority --}}
  <div>
    <label class="block text-sm font-extrabold text-gray-800 mb-1" for="priority">Priority</label>
    <div class="relative">
      <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">⚡</span>
      <select
        id="priority"
        name="priority"
        class="w-full appearance-none rounded-xl border-gray-300 pl-10 pr-10 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('priority') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @enderror"
      >
        <option value="1" @selected($prioValue === 1)>Low</option>
        <option value="2" @selected($prioValue === 2)>Medium</option>
        <option value="3" @selected($prioValue === 3)>High</option>
      </select>
      <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">▾</span>
    </div>
  </div>

  {{-- Due --}}
  <div>
    <label class="block text-sm font-extrabold text-gray-800 mb-1" for="due_at">Due</label>
    <div class="relative">
      <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">🕒</span>
      <input
        id="due_at"
        name="due_at"
        type="datetime-local"
        value="{{ $dueRaw }}"
        class="w-full rounded-xl border-gray-300 pl-10 pr-3 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('due_at') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @enderror"
      >
    </div>
  </div>

  {{-- Description --}}
  <div class="md:col-span-2">
    <label class="block text-sm font-extrabold text-gray-800 mb-1" for="description">Description</label>
    <textarea
      id="description"
      name="description"
      rows="6"
      maxlength="1000"
      placeholder="Add details, notes, or checklist…"
      class="w-full rounded-xl border-gray-300 px-3 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('description') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @enderror"
    >{{ $descValue }}</textarea>
  </div>

  {{-- Completed toggle (edit only) --}}
  @if($todo)
    <div class="md:col-span-2">
      <label class="flex items-center justify-between gap-4 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
        <span class="text-sm font-extrabold text-gray-800">Mark as completed</span>
        <span class="relative inline-flex items-center">
          <input type="checkbox" name="is_completed" value="1" class="peer sr-only"
                 @checked(old('is_completed', (bool) $todo->is_completed))>
          <span class="h-6 w-11 rounded-full bg-gray-300 peer-checked:bg-emerald-500 transition"></span>
          <span class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition peer-checked:translate-x-5"></span>
        </span>
      </label>
    </div>
  @endif
</div>