<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Study Groups Card -->
                <div class="bg-white/10 backdrop-blur-sm rounded-lg shadow-lg border border-white/20 p-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Study Groups</h3>
                    <div class="space-y-3">
                        <a href="{{ route('study-groups.index') }}" class="block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                            Browse Study Groups
                        </a>
                        <a href="{{ route('study-groups.create') }}" class="block bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
                            Create New Group
                        </a>
                    </div>
                </div>

                <!-- Flashcards Card -->
                <div class="bg-white/10 backdrop-blur-sm rounded-lg shadow-lg border border-white/20 p-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Flashcards</h3>
                    <div class="space-y-3">
                        <a href="{{ route('flashcards.index') }}" class="block bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors">
                            Browse Flashcards
                        </a>
                        <a href="{{ route('flashcards.create') }}" class="block bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition-colors">
                            Create New Flashcard
                        </a>
                    </div>
                </div>

                <!-- Quick Actions Card -->
                <div class="bg-white/10 backdrop-blur-sm rounded-lg shadow-lg border border-white/20 p-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Quick Actions</h3>
                    <div class="space-y-3">
                        <a href="{{ route('profile.edit') }}" class="block bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
                            Edit Profile
                        </a>
                        <a href="{{ route('whiteboard') }}" class="block bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg transition-colors">
                            Whiteboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
