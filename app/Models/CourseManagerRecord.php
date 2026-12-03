<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseManagerRecord extends Model
{
    protected $table = 'b0342_record';

    protected $fillable = ['course_name', 'cohort_code', 'seat_count', 'fee_balance', 'opened_on', 'window_start'];

    protected $casts = ['fee_balance' => 'decimal:2', 'opened_on' => 'date', 'window_start' => 'datetime'];
}
