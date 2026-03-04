@vite(['resources/css/app.css', 'resources/js/app.js'])

<div class="flex flex-col items-center justify-center min-h-screen bg-gray-100">
    <div class="bg-white shadow-md rounded-lg p-8 max-w-md w-full">
        <h1 class="text-3xl font-bold text-center mb-6">Detail Antrian</h1>
        
        <div class="space-y-4">
            <div class="border-b pb-3">
                <p class="text-sm text-gray-600">Nomor Antrian</p>
                <p class="text-2xl font-bold text-blue-600">{{ $queueItem->queue_num }}</p>
            </div>
            
            <div class="border-b pb-3">
                <p class="text-sm text-gray-600">Status</p>
                <p class="text-lg font-semibold">
                    <span class="inline-block px-3 py-1 rounded-full 
                        {{ $queueItem->status === 'In Process' ? 'bg-yellow-200 text-yellow-800' : 'bg-green-200 text-green-800' }}">
                        {{ $queueItem->status }}
                    </span>
                </p>
            </div>
            
            <div class="border-b pb-3">
                <p class="text-sm text-gray-600">Unique ID</p>
                <p class="text-xs font-mono text-gray-800 break-all">{{ $queueItem->unique_id }}</p>
            </div>
            
            <div class="border-b pb-3">
                <p class="text-sm text-gray-600">Waktu Dibuat</p>
                <p class="text-sm text-gray-800">{{ $queueItem->created_at->format('d M Y, H:i:s') }}</p>
            </div>
        </div>
        
        <div class="mt-6 text-center">
            <a href="/queue" class="text-blue-500 hover:text-blue-700 underline">
                Back to Queue
            </a>
        </div>
    </div>
</div>
