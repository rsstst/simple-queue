<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class queue_list extends Model
{
    protected $table = 'queue_lists';

    protected $fillable = [
        'unique_id',
        'queue_num',
        'status',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->unique_id)) {
                $model->unique_id = (string) Str::uuid();
            }

            if (empty($model->queue_num)) {
                // Generate date prefix: ddmmyy
                $datePrefix = now()->format('dmy');

                // Find the max queue_num for today
                $latestQueue = static::where('queue_num', 'LIKE', $datePrefix.'%')
                    ->orderBy('queue_num', 'desc')
                    ->first();

                if ($latestQueue) {
                    // Extract the last 4 digits and increment
                    $lastSequence = (int) substr($latestQueue->queue_num, -4);
                    $newSequence = $lastSequence + 1;
                } else {
                    // First queue of the day
                    $newSequence = 1;
                }

                // Format as ddmmyyqqqq (4 digits for sequence)
                $model->queue_num = $datePrefix.str_pad($newSequence, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
