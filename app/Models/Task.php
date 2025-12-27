<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [

        'title',
        'description',
        'is_completed',
        'due_date',
        'due_time',
        'priority',
        'is_recurring',
        'repeat_type',
        'next_due_date',
        'repeat_end_date',
        'user_id',

    ];


     protected $casts = [
        'is_completed' => 'boolean',
    ];

    public function user() 
    {
        return $this->belongsTo(User::class);
    }


}
