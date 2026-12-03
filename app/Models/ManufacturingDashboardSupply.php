<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingDashboardSupply extends Model
{
    protected $table = 'b0183_supply';

    protected $fillable = ['item_name', 'sku_code', 'preferred', 'min_order', 'quality_ok', 'warehouse_name'];

    protected $casts = ['preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
