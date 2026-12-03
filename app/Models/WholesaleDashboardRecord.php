<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleDashboardRecord extends Model
{
    protected $table = 'b0784_record';

    protected $fillable = ['order_no', 'account_name', 'priority_band', 'quantity_count', 'handler_name', 'window_end'];

    protected $casts = ['window_end' => 'datetime'];
}
