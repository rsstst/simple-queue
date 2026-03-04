@vite(['resources/css/app.css', 'resources/js/app.js'])

<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Antrian Masuk</h1>
    <a href="/queue/done" class="text-blue-500 hover:text-blue-700">Antrian lama</a>
    <a href="/queue" class="text-blue-500 hover:text-blue-700">Antri</a>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-4">
        @foreach ($queue_lists as $q)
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
                    <form action="{{ route('queue.destroy', $q->unique_id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
                                onclick="return confirm('Selesaikan antrian ini?')">
                            Done
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
