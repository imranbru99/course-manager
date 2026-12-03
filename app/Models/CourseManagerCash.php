<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseManagerCash extends Model
{
    protected $table = 'b0342_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'currency_code', 'issued_on', 'paid_amount', 'method_name'];

    protected $casts = ['receipt_sent' => 'boolean', 'issued_on' => 'date', 'paid_amount' => 'decimal:2'];
}
