<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingDashboardParty extends Model
{
    protected $table = 'b0183_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'reference_code', 'due_on', 'window_start'];

    protected $casts = ['due_on' => 'date', 'window_start' => 'datetime'];
}
