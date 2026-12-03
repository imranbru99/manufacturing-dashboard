<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingDashboardRecord extends Model
{
    protected $table = 'b0183_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'plant_note', 'location_name', 'money_amount'];

    protected $casts = ['money_amount' => 'decimal:2'];
}
