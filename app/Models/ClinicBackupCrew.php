<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicBackupCrew extends Model
{
    protected $table = 'b0324_crew';

    protected $fillable = ['skill_name', 'overtime_ok', 'badge_code', 'shift_name', 'hired_on', 'hours_week'];

    protected $casts = ['overtime_ok' => 'boolean', 'hired_on' => 'date'];
}
