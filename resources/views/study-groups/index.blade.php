<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Study Groups') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('study-groups.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                    Create New Study Group
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($studyGroups as $group)
                <div class="bg-white/10 backdrop-blur-sm rounded-lg shadow-lg border border-white/20 p-6">
                    <h3 class="text-xl font-semibold text-white mb-2">{{ $group->name }}</h3>
                    <p class="text-gray-300 mb-4">{{ $group->description }}</p>
                    <div class="flex justify-between items-center mb-4">
                        <span class="bg-blue-600 text-white px-2 py-1 rounded text-sm">{{ $group->subject }}</span>
                        <span class="text-gray-300 text-sm">{{ $group->users->count() }}/{{ $group->max_members }} members</span>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('study-groups.show', $group) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                            View
                        </a>
                        @if(!$group->users->contains(auth()->id()))
                            <form action="{{ route('study-groups.join', $group) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">
                                    Join
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
