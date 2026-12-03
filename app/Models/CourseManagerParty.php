<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseManagerParty extends Model
{
    protected $table = 'b0342_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'enrolled_on', 'active_student', 'credit_ok'];

    protected $casts = ['enrolled_on' => 'date', 'active_student' => 'boolean', 'credit_ok' => 'boolean'];
}
