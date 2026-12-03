<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseManagerCrew extends Model
{
    protected $table = 'b0342_crew';

    protected $fillable = ['station_name', 'review_on', 'emergency_name', 'language_name', 'shift_name', 'active_crew'];

    protected $casts = ['review_on' => 'date', 'active_crew' => 'boolean'];
}
