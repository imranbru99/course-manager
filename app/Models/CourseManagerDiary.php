<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseManagerDiary extends Model
{
    protected $table = 'b0342_diary';

    protected $fillable = ['owner_name', 'location_name', 'closed_flag', 'severity', 'minutes_spent', 'public_flag'];

    protected $casts = ['closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
