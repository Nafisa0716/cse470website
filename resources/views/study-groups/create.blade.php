<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Create Study Group') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/10 backdrop-blur-sm rounded-lg shadow-lg border border-white/20 p-6">
                <form action="{{ route('study-groups.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-white text-sm font-bold mb-2">Name</label>
                        <input type="text" name="name" class="w-full px-3 py-2 border rounded-lg bg-white/20 text-white placeholder-gray-300" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-white text-sm font-bold mb-2">Subject</label>
                        <input type="text" name="subject" class="w-full px-3 py-2 border rounded-lg bg-white/20 text-white placeholder-gray-300" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-white text-sm font-bold mb-2">Description</label>
                        <textarea name="description" rows="3" class="w-full px-3 py-2 border rounded-lg bg-white/20 text-white placeholder-gray-300"></textarea>
                    </div>
                    <div class="mb-6">
                        <label class="block text-white text-sm font-bold mb-2">Max Members</label>
                        <input type="number" name="max_members" min="2" max="10" value="5" class="w-full px-3 py-2 border rounded-lg bg-white/20 text-white">
                    </div>
                    <div class="flex gap-4">
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                            Create Group
                        </button>
                        <a href="{{ route('study-groups.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
