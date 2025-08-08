<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Collaborative Whiteboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/10 backdrop-blur-sm rounded-lg shadow-lg border border-white/20 p-6">
                <div class="mb-6">
                    <div class="flex gap-4 mb-4">
                        <button id="pen" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Pen</button>
                        <button id="eraser" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">Eraser</button>
                        <button id="rectangle" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">Rectangle</button>
                        <button id="circle" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg">Circle</button>
                        <button id="clear" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">Clear</button>
                    </div>
                    <div class="flex gap-4 items-center">
                        <label class="text-white">Color:</label>
                        <input type="color" id="color" value="#000000" class="w-12 h-8">
                        <label class="text-white">Size:</label>
                        <input type="range" id="size" min="1" max="20" value="5" class="w-32">
                    </div>
                </div>
                
                <canvas id="whiteboard" class="border border-white/20 rounded-lg bg-white" width="800" height="600"></canvas>
            </div>
        </div>
    </div>

    <script>
        const canvas = document.getElementById('whiteboard');
        const ctx = canvas.getContext('2d');
        let isDrawing = false;
        let currentTool = 'pen';
        let currentColor = '#000000';
        let currentSize = 5;

        // Tool selection
        document.getElementById('pen').addEventListener('click', () => currentTool = 'pen');
        document.getElementById('eraser').addEventListener('click', () => currentTool = 'eraser');
        document.getElementById('rectangle').addEventListener('click', () => currentTool = 'rectangle');
        document.getElementById('circle').addEventListener('click', () => currentTool = 'circle');
        document.getElementById('clear').addEventListener('click', () => {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        });

        // Color and size
        document.getElementById('color').addEventListener('change', (e) => currentColor = e.target.value);
        document.getElementById('size').addEventListener('change', (e) => currentSize = e.target.value);

        // Drawing events
        canvas.addEventListener('mousedown', startDrawing);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', stopDrawing);
        canvas.addEventListener('mouseout', stopDrawing);

        function startDrawing(e) {
            isDrawing = true;
            draw(e);
        }

        function draw(e) {
            if (!isDrawing) return;

            const rect = canvas.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            ctx.lineWidth = currentSize;
            ctx.lineCap = 'round';

            if (currentTool === 'pen') {
                ctx.strokeStyle = currentColor;
                ctx.lineTo(x, y);
                ctx.stroke();
                ctx.beginPath();
                ctx.moveTo(x, y);
            } else if (currentTool === 'eraser') {
                ctx.strokeStyle = '#ffffff';
                ctx.lineTo(x, y);
                ctx.stroke();
                ctx.beginPath();
                ctx.moveTo(x, y);
            }
        }

        function stopDrawing() {
            isDrawing = false;
            ctx.beginPath();
        }

        // Initialize canvas
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
    </script>
</x-app-layout>
