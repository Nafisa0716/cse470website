<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ $studyGroup->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Group Info -->
                <div class="lg:col-span-1">
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg shadow-lg border border-white/20 p-6">
                        <h3 class="text-xl font-semibold text-white mb-4">Group Information</h3>
                        <div class="space-y-3 text-gray-300">
                            <p><strong class="text-white">Subject:</strong> {{ $studyGroup->subject }}</p>
                            <p><strong class="text-white">Description:</strong> {{ $studyGroup->description }}</p>
                            <p><strong class="text-white">Members:</strong> {{ $studyGroup->users->count() }}/{{ $studyGroup->max_members }}</p>
                            <p><strong class="text-white">Created by:</strong> {{ $studyGroup->creator->name }}</p>
                        </div>
                        
                        <div class="mt-6">
                            <h4 class="text-lg font-semibold text-white mb-3">Members</h4>
                            <div class="space-y-2">
                                @foreach($studyGroup->users as $user)
                                <div class="flex items-center justify-between bg-white/5 rounded p-2">
                                    <span class="text-gray-300">{{ $user->name }}</span>
                                    <span class="text-xs bg-blue-600 text-white px-2 py-1 rounded">{{ $user->pivot->role }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chat Section -->
                <div class="lg:col-span-2">
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg shadow-lg border border-white/20 p-6">
                        <h3 class="text-xl font-semibold text-white mb-4">Group Chat</h3>
                        
                        <!-- Messages -->
                        <div id="messages" class="h-96 overflow-y-auto mb-4 space-y-3">
                            @foreach($studyGroup->chatMessages as $message)
                            <div class="flex items-start space-x-3">
                                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-sm">
                                    {{ substr($message->user->name, 0, 1) }}
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center space-x-2">
                                        <span class="text-white font-semibold">{{ $message->user->name }}</span>
                                        <span class="text-gray-400 text-sm">{{ $message->created_at->format('H:i') }}</span>
                                    </div>
                                    <p class="text-gray-300">{{ $message->message }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Message Input -->
                        <form id="chat-form" class="flex space-x-2">
                            @csrf
                            <input type="text" id="message-input" placeholder="Type your message..." 
                                   class="flex-1 px-3 py-2 border rounded-lg bg-white/20 text-white placeholder-gray-300">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                                Send
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Simple real-time chat functionality
        const messagesContainer = document.getElementById('messages');
        const chatForm = document.getElementById('chat-form');
        const messageInput = document.getElementById('message-input');

        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = messageInput.value.trim();
            if (!message) return;

            try {
                const response = await fetch('{{ route("chat.store", $studyGroup) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ message })
                });

                const newMessage = await response.json();
                addMessageToChat(newMessage);
                messageInput.value = '';
            } catch (error) {
                console.error('Error sending message:', error);
            }
        });

        function addMessageToChat(message) {
            const messageDiv = document.createElement('div');
            messageDiv.className = 'flex items-start space-x-3';
            messageDiv.innerHTML = `
                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-sm">
                    ${message.user.name.charAt(0)}
                </div>
                <div class="flex-1">
                    <div class="flex items-center space-x-2">
                        <span class="text-white font-semibold">${message.user.name}</span>
                        <span class="text-gray-400 text-sm">${new Date(message.created_at).toLocaleTimeString()}</span>
                    </div>
                    <p class="text-gray-300">${message.message}</p>
                </div>
            `;
            messagesContainer.appendChild(messageDiv);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }
    </script>
</x-app-layout>
