<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseManagerSupply extends Model
{
    protected $table = 'b0342_supply';

    protected $fillable = ['currency_code', 'pack_qty', 'last_cost', 'lead_days', 'next_delivery', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
