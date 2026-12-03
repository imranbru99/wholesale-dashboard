<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleDashboardCrew extends Model
{
    protected $table = 'b0784_crew';

    protected $fillable = ['phone_no', 'hours_week', 'overtime_ok', 'badge_code', 'language_name', 'shift_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
