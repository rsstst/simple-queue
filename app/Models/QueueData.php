<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QueueData extends Model
{
    protected $table = 'queue_data';

    protected $fillable = [
        'unique_id',
        'queue_num',
        'status',
        'completed_at',
    ];
}
