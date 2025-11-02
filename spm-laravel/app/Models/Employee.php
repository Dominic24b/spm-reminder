<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'position',
        'spm_due_date',
        'reminder_sent',
    ];

    protected $casts = [
        'spm_due_date' => 'date',
        'reminder_sent' => 'boolean',
    ];
}
