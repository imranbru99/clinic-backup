<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicBackupParty extends Model
{
    protected $table = 'b0324_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'next_visit', 'account_note', 'window_end'];

    protected $casts = ['next_visit' => 'date', 'window_end' => 'datetime'];
}
