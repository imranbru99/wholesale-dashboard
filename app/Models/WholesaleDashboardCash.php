<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleDashboardCash extends Model
{
    protected $table = 'b0784_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'issued_on', 'net_amount', 'tax_amount', 'money_state'];

    protected $casts = ['receipt_sent' => 'boolean', 'issued_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
