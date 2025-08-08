<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Flashcards') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('flashcards.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                    Create New Flashcard
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($flashcards as $flashcard)
                <div class="bg-white/10 backdrop-blur-sm rounded-lg shadow-lg border border-white/20 p-6">
                    <div class="flex justify-between items-start mb-4">
                        <span class="bg-purple-600 text-white px-2 py-1 rounded text-sm">{{ $flashcard->subject }}</span>
                        <span class="bg-{{ $flashcard->difficulty === 'easy' ? 'green' : ($flashcard->difficulty === 'medium' ? 'yellow' : 'red') }}-600 text-white px-2 py-1 rounded text-sm">{{ ucfirst($flashcard->difficulty) }}</span>
                    </div>
                    <h3 class="text-lg font-semibold text-white mb-3">{{ $flashcard->question }}</h3>
                    <p class="text-gray-300 mb-4">{{ Str::limit($flashcard->answer, 100) }}</p>
                    <div class="flex gap-2">
                        <a href="{{ route('flashcards.show', $flashcard) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                            View
                        </a>
                        @if($flashcard->created_by === auth()->id())
                            <a href="{{ route('flashcards.edit', $flashcard) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1 rounded text-sm">
                                Edit
                            </a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
