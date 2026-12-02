<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarcodeScannerRetailSupply extends Model
{
    protected $table = 'b0004_supply';

    protected $fillable = ['supplier_name', 'item_name', 'last_cost', 'next_delivery', 'contract_until', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'contract_until' => 'date'];
}
