<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingDashboardCrew extends Model
{
    protected $table = 'b0183_crew';

    protected $fillable = ['role_title', 'shift_name', 'hired_on', 'skill_name', 'emergency_name', 'language_name'];

    protected $casts = ['hired_on' => 'date'];
}
