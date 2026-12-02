<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarcodeScannerRetailCash extends Model
{
    protected $table = 'b0004_cash';

    protected $fillable = ['money_title', 'payer_name', 'due_on', 'net_amount', 'money_state', 'reference_code'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2'];
}
