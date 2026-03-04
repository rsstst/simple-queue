<?php

use Illuminate\Support\Facades\Route;
use App\Models\queue_list;
use App\Http\Controllers\queueController;
use App\Models\QueueData;

Route::get('/home', function () {
    return view('home', ['queue_lists' => queue_list::all()]);
});

Route::get('/queue', function () {
    return view('queue');
});

Route::get('/queue/done', function () {
    return view('queue-data', ['queue_data' => QueueData::all()]);
});

Route::post('/queue', [queueController::class, 'store'])->name('queue.store');
Route::get('/queue/create', [queueController::class, 'create'])->name('queue.create');
Route::get('/queue/{uniqueId}', [queueController::class, 'show'])->name('queue.show');
Route::delete('/queue/{uniqueId}', [queueController::class, 'destroy'])->name('queue.destroy');