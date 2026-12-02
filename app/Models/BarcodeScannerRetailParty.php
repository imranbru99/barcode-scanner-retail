<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarcodeScannerRetailParty extends Model
{
    protected $table = 'b0004_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'lifetime_spend', 'phone_no', 'location_name'];

    protected $casts = ['lifetime_spend' => 'decimal:2'];
}
