<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'task_title',
        'description',
        'task_type',
        'start_date',
        'end_date',
        'assigned_user',
        'feedback',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'assigned_user');
    }
}
