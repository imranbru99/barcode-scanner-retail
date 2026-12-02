<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarcodeScannerRetailCrew extends Model
{
    protected $table = 'b0004_crew';

    protected $fillable = ['crew_name', 'role_title', 'hourly_rate', 'active_crew', 'badge_code', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
