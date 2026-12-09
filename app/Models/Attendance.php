<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'member_id',
        'attendance_date',
        'check_in',
        'check_out',
        'status',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
