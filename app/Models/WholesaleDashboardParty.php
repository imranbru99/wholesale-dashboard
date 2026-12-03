<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleDashboardParty extends Model
{
    protected $table = 'b0784_party';

    protected $fillable = ['account_name', 'contact_name', 'priority_band', 'handler_name', 'tax_amount', 'source_name'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
