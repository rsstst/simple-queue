@vite(['resources/css/app.css', 'resources/js/app.js'])

<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Data Antrian</h1>
    <a href="/home" class="text-blue-500 hover:text-blue-700">Kembali</a>

    <div class="space-y-4">
        @foreach ($queue_data as $q)
            <div class="bg-white shadow-md rounded-lg p-4 flex justify-between items-center">
                <div>
                    <p class="font-semibold">Nomor Antrian: <span class="text-blue-600">{{ $q->queue_num }}</span></p>
                    <p class="text-gray-600">Status: {{ $q->status }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('queue.show', $q->unique_id) }}" 
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Check
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>
