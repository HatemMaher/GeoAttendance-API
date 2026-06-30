<?php

namespace Modules\Attendance\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
// use Model\User;

class Attendance extends Model
{
    protected $fillable = [
        'user_id',
        'check_in_latitude',
        'check_in_longitude',
        'checked_in_at',
        
        'check_out_latitude',
        'check_out_longitude',
        'checked_out_at',
    ];

}
