<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-100">Užduotis</h2>
                <p class="text-sm text-gray-300">{{ $task->title }}</p>
            </div>

            <a href="{{ route('tasks.index') }}"
               class="text-sm px-3 py-2 rounded-lg border border-gray-700
                      text-gray-200 hover:bg-gray-800 hover:text-white transition">
                ← Grįžti į sąrašą
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto space-y-6 px-4 sm:px-6 lg:px-8">

        {{-- UŽDUOTIES INFO --}}
        <div class="bg-gray-800 rounded-2xl shadow-sm border border-gray-700">
            <div class="p-5 space-y-3">
                <div class="text-lg font-semibold text-gray-100">
                    {{ $task->title }}
                </div>

                <div class="text-sm text-gray-300">
                    Sukūrė: <span class="font-medium text-gray-100">{{ $task->creator->name }}</span>
                    • Priskirta: <span class="font-medium text-gray-100">{{ $task->assignee?->name ?? '—' }}</span>
                    • Statusas: <span class="font-medium text-gray-100">{{ ucfirst($task->status) }}</span>
                </div>

                @if($task->description)
                    <div class="text-sm text-gray-200 whitespace-pre-line">
                        {{ $task->description }}
                    </div>
                @endif
            </div>
        </div>

        {{-- KOMENTARAI --}}
        <div class="bg-gray-800 rounded-2xl shadow-sm border border-gray-700">
            <div class="p-5 space-y-4">

                <h3 class="font-semibold text-gray-100">
                    Komentarai ({{ $task->comments->count() }})
                </h3>

                {{-- Komentarų sąrašas --}}
                <div class="space-y-3">
                    @forelse($task->comments as $comment)
                        @php
                            $initials = collect(explode(' ', $comment->user->name))
                                ->filter()
                                ->take(2)
                                ->map(fn($p) => mb_strtoupper(mb_substr($p, 0, 1)))
                                ->join('');
                        @endphp

                        <div class="rounded-2xl border border-gray-700 bg-gray-900 p-4">
                            <div class="flex items-start gap-3">
                                <div class="h-9 w-9 rounded-full bg-gray-800 border border-gray-700
                                            flex items-center justify-center text-xs font-semibold text-gray-100">
                                    {{ $initials }}
                                </div>

                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <div class="text-sm font-semibold text-gray-100">
                                            {{ $comment->user->name }}
                                        </div>

                                        <div class="flex items-center gap-3">
                                            <div class="text-xs text-gray-400">
                                                {{ $comment->created_at->diffForHumans() }}
                                            </div>

                                            {{-- TRINTI KOMENTARĄ --}}
                                            <form method="POST"
                                                  action="{{ route('comments.destroy', $comment) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-xs text-red-400 hover:text-red-300 underline">
                                                    Trinti
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <div class="mt-2 text-sm text-gray-200 whitespace-pre-line">
                                        {{ $comment->body }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-sm text-gray-400 italic">
                            Komentarų dar nėra.
                        </div>
                    @endforelse
                </div>

                {{-- PRIDĖTI KOMENTARĄ --}}
                <div class="pt-3 border-t border-gray-700">
                    <form method="POST"
                          action="{{ route('tasks.comments.store', $task) }}"
                          class="space-y-3">
                        @csrf

                        <label class="text-xs font-medium text-gray-200">
                            Naujas komentaras
                        </label>

                        <textarea name="body" rows="3" required
                                  class="w-full rounded-2xl border border-gray-700 bg-gray-900 text-gray-100
                                         placeholder:text-gray-500 focus:ring-0 focus:border-gray-500"
                                  placeholder="Parašyk komentarą..."></textarea>

                        @error('body')
                            <div class="text-sm text-red-300">{{ $message }}</div>
                        @enderror

                        <div class="flex justify-end">
                            <button class="rounded-xl bg-white text-gray-900 px-4 py-2.5
                                           hover:bg-gray-200 transition font-semibold">
                                Pridėti komentarą
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>

    </div>
</x-app-layout>
