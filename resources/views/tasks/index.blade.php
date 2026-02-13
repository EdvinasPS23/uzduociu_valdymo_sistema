<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-100">Užduotys</h2>
                
            </div>
            <a href="{{ route('dashboard') }}"
               class="text-sm px-3 py-2 rounded-lg border border-gray-700
                      text-gray-200 hover:bg-gray-800 hover:text-white transition">
                Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto space-y-6 px-4 sm:px-6 lg:px-8">

        {{-- Create bar --}}
        <div class="bg-gray-800 rounded-2xl shadow-sm border border-gray-700">
            <div class="p-4 sm:p-5">
                <form method="POST" action="{{ route('tasks.store') }}"
                      class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                    @csrf

                    <div class="md:col-span-4">
                        <label class="text-xs font-medium text-gray-200">Pavadinimas</label>
                        <input name="title" required
                               class="mt-1 w-full rounded-xl border-gray-700 bg-gray-900 text-gray-100
                                      placeholder:text-gray-500 focus:ring-0 focus:border-gray-500"
                               placeholder="Pvz. Paruošti prezentaciją">
                    </div>

                    <div class="md:col-span-3">
                        <label class="text-xs font-medium text-gray-200">Priskirti</label>
                        <select name="assignee_id"
                                class="mt-1 w-full rounded-xl border-gray-700 bg-gray-900 text-gray-100">
                            <option value="">— Nepriskirta —</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-xs font-medium text-gray-200">Terminas</label>
                        <input type="date" name="due_date"
                               class="mt-1 w-full rounded-xl border-gray-700 bg-gray-900 text-gray-100">
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-xs font-medium text-gray-200">Prioritetas</label>
                        <select name="priority"
                                class="mt-1 w-full rounded-xl border-gray-700 bg-gray-900 text-gray-100">
                            <option value="1">Low</option>
                            <option value="2" selected>Medium</option>
                            <option value="3">High</option>
                            <option value="4">Urgent</option>
                        </select>
                    </div>

                    <div class="md:col-span-1">
                        <button
                            class="w-full rounded-xl bg-white text-gray-900 px-4 py-2.5
                                   hover:bg-gray-200 transition shadow-sm font-semibold">
                            Pridėti
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Kanban columns --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            @foreach(['todo' => 'To do', 'doing' => 'Doing', 'done' => 'Done'] as $key => $label)
                <div class="bg-gray-800 rounded-2xl shadow-sm border border-gray-700">
                    <div class="p-4 sm:p-5">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <div class="h-2.5 w-2.5 rounded-full
                                    {{ $key === 'todo' ? 'bg-gray-400' : ($key === 'doing' ? 'bg-blue-400' : 'bg-green-400') }}">
                                </div>
                                <div class="font-semibold text-gray-100">{{ $label }}</div>
                            </div>
                            <div class="text-xs px-2 py-1 rounded-full bg-gray-900 text-gray-200 border border-gray-700">
                                {{ $columns[$key]->count() }}
                            </div>
                        </div>

                        <div class="mt-4 space-y-3">
                            @forelse($columns[$key] as $task)

                                @php
                                    $priorityText = [1=>'Low',2=>'Medium',3=>'High',4=>'Urgent'][$task->priority];
                                    $priorityClass = match($task->priority) {
                                        1 => 'bg-gray-900 text-gray-200 border border-gray-700',
                                        2 => 'bg-blue-900/40 text-blue-200 border border-blue-700/40',
                                        3 => 'bg-orange-900/40 text-orange-200 border border-orange-700/40',
                                        4 => 'bg-red-900/40 text-red-200 border border-red-700/40',
                                    };

                                    $isOverdue = $task->due_date
                                        && $task->status !== 'done'
                                        && $task->due_date->isPast();

                                    $dueClass = $isOverdue
                                        ? 'bg-red-900/40 text-red-200 border border-red-700/40'
                                        : 'bg-gray-900 text-gray-200 border border-gray-700';

                                    $initials = collect(explode(' ', $task->assignee?->name ?? ''))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn($p) => mb_strtoupper(mb_substr($p, 0, 1)))
                                        ->join('');
                                @endphp

                                <div class="rounded-2xl border border-gray-700 bg-gray-850 p-4
                                            hover:border-gray-500 hover:shadow-lg transition">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <a href="{{ route('tasks.show', $task) }}"
                                               class="font-semibold text-gray-100 hover:text-white transition underline-offset-4 hover:underline">
                                                {{ $task->title }}
                                            </a>

                                            <div class="mt-2 flex flex-wrap items-center gap-2 text-xs">
                                                <span class="px-2 py-1 rounded-full {{ $priorityClass }}">
                                                    {{ $priorityText }}
                                                </span>

                                                @if($task->due_date)
                                                    <span class="px-2 py-1 rounded-full {{ $dueClass }}">
                                                        {{ $task->due_date->format('Y-m-d') }}
                                                        @if($isOverdue) • Overdue @endif
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="h-9 w-9 rounded-full bg-gray-900 border border-gray-700
                                                    flex items-center justify-center text-xs font-semibold
                                                    text-gray-100">
                                            {{ $initials !== '' ? $initials : '—' }}
                                        </div>
                                    </div>

                                    <div class="mt-3 flex items-center justify-between">
                                        <div class="text-xs text-gray-300">
                                            {{ $task->assignee?->name ?? 'Nepriskirta' }}
                                        </div>

                                        <div class="flex items-center gap-2 text-sm">
                                            @foreach(['todo','doing','done'] as $status)
                                                @if($task->status !== $status)
                                                    <form method="POST" action="{{ route('tasks.status', $task) }}">
                                                        @csrf @method('PATCH')
                                                        <input type="hidden" name="status" value="{{ $status }}">
                                                        <button class="text-xs px-2 py-1 rounded-lg
                                                                       border border-gray-700 text-gray-200
                                                                       hover:bg-gray-700/40 hover:text-white transition">
                                                            {{ ucfirst($status) }}
                                                        </button>
                                                    </form>
                                                @endif
                                            @endforeach

                                            <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                                                @csrf @method('DELETE')
                                                <button class="text-xs px-2 py-1 rounded-lg
                                                               border border-red-700/50 text-red-300
                                                               hover:bg-red-900/30 hover:text-red-200 transition">
                                                    Trinti
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            @empty
                                <div class="text-sm text-gray-400 italic">
                                    Tuščia.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</x-app-layout>