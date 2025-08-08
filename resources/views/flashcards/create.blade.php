<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Create Flashcard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/10 backdrop-blur-sm rounded-lg shadow-lg border border-white/20 p-6">
                <form action="{{ route('flashcards.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-white text-sm font-bold mb-2">Subject</label>
                        <input type="text" name="subject" class="w-full px-3 py-2 border rounded-lg bg-white/20 text-white placeholder-gray-300" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-white text-sm font-bold mb-2">Question</label>
                        <input type="text" name="question" class="w-full px-3 py-2 border rounded-lg bg-white/20 text-white placeholder-gray-300" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-white text-sm font-bold mb-2">Answer</label>
                        <textarea name="answer" rows="4" class="w-full px-3 py-2 border rounded-lg bg-white/20 text-white placeholder-gray-300" required></textarea>
                    </div>
                    <div class="mb-6">
                        <label class="block text-white text-sm font-bold mb-2">Difficulty</label>
                        <select name="difficulty" class="w-full px-3 py-2 border rounded-lg bg-white/20 text-white">
                            <option value="easy">Easy</option>
                            <option value="medium" selected>Medium</option>
                            <option value="hard">Hard</option>
                        </select>
                    </div>
                    <div class="flex gap-4">
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                            Create Flashcard
                        </button>
                        <a href="{{ route('flashcards.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
