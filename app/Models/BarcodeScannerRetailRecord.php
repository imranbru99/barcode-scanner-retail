<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarcodeScannerRetailRecord extends Model
{
    protected $table = 'b0004_record';

    protected $fillable = ['barcode_value', 'symbology', 'label_count', 'scan_location', 'matched_sku', 'window_start'];

    protected $casts = ['window_start' => 'datetime'];
}
