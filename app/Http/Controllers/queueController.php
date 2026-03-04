<?php

namespace App\Http\Controllers;

use App\Models\queue_list;
use App\Models\QueueData;
use Illuminate\Http\Request;

class queueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $queueItem = queue_list::create([
            'status' => 'In Process',
        ]);

        return redirect()->route('queue.show', ['uniqueId' => $queueItem->unique_id]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $queueItem = queue_list::create([
            'status' => 'In Process',
        ]);
        return redirect()->route('queue.show', ['uniqueId' => $queueItem->unique_id]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $uniqueId)
    {
        $queueItem = queue_list::where('unique_id', $uniqueId)->first();
        if (!$queueItem) {
            $queueItem = QueueData::where('unique_id', $uniqueId)->first();
        }
        if (!$queueItem) {
            abort(404);
        }

        return view('queue-detail', ['queueItem' => $queueItem]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(queue_list $queue_list)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, queue_list $queue_list)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uniqueId)
    {
        $queueItem = queue_list::where('unique_id', $uniqueId)->firstOrFail();

        // Move to queue_data table
        QueueData::create([
            'unique_id' => $queueItem->unique_id,
            'queue_num' => $queueItem->queue_num,
            'status' => 'Selesai',
            'completed_at' => now(),
            'created_at' => $queueItem->created_at,
            'updated_at' => now(),
        ]);

        // Delete from queue_lists
        $queueItem->delete();

        return redirect('/home')->with('success', 'Antrian selesai');
    }
}
