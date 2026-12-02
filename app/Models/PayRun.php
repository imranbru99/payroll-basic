<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayRun extends Model
{
    protected $table = 'pay_runs';

    protected $fillable = ['pay_date', 'headcount', 'total', 'sent'];

    protected $casts = ['pay_date' => 'date', 'total' => 'decimal:2', 'sent' => 'boolean'];
}
