<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicBackupCash extends Model
{
    protected $table = 'b0324_cash';

    protected $fillable = ['reference_code', 'chase_on', 'receipt_sent', 'issued_on', 'net_amount', 'money_state'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'issued_on' => 'date', 'net_amount' => 'decimal:2'];
}
