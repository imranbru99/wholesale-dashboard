<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleDashboardDiary extends Model
{
    protected $table = 'b0784_diary';

    protected $fillable = ['attachment_ref', 'public_flag', 'diary_note', 'happened_at', 'follow_up_on', 'entry_body'];

    protected $casts = ['public_flag' => 'boolean', 'happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
