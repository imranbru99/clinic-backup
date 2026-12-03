<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicBackupRecord extends Model
{
    protected $table = 'b0324_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'due_on', 'window_start', 'tax_amount'];

    protected $casts = ['fee_amount' => 'decimal:2', 'due_on' => 'date', 'window_start' => 'datetime', 'tax_amount' => 'decimal:2'];
}
