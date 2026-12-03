<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleDashboardSupply extends Model
{
    protected $table = 'b0784_supply';

    protected $fillable = ['sku_code', 'last_cost', 'quality_ok', 'warehouse_name', 'tax_number', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
