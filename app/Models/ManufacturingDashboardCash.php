<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingDashboardCash extends Model
{
    protected $table = 'b0183_cash';

    protected $fillable = ['payer_name', 'issued_on', 'net_amount', 'reference_code', 'chase_on', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'chase_on' => 'date', 'approved_flag' => 'boolean'];
}
