<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarcodeScannerRetailDiary extends Model
{
    protected $table = 'b0004_diary';

    protected $fillable = ['entry_title', 'happened_on', 'follow_up_on', 'closed_flag', 'next_step', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
