@vite(['resources/css/app.css', 'resources/js/app.js'])

<div class="flex flex-col items-center justify-center min-h-screen bg-gray-100 space-y-8 p-4">
    <!-- Button Section -->
    <div class="bg-white shadow-md rounded-lg p-8 text-center">
        <h1 class="text-2xl font-bold text-center mb-4">Join Queue</h1>
        <form action="{{ route('queue.store') }}" method="POST">
            @csrf
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded text-lg">
                Antri
            </button>
        </form>
    </div>

    <!-- QR Code Section -->
    <div class="bg-white shadow-md rounded-lg p-8">
        <h2 class="text-xl font-bold text-center mb-4">Scan to Queue</h2>
        
        <div class="flex justify-center mb-4">
            {!! QrCode::size(250)->generate(route('queue.create')) !!}
        </div>
        
        <p class="text-center text-gray-600 text-sm">Scan this QR code to join the queue</p>
    </div>
</div>
