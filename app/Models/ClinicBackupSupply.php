<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicBackupSupply extends Model
{
    protected $table = 'b0324_supply';

    protected $fillable = ['sku_code', 'lead_days', 'min_order', 'quality_ok', 'warehouse_name', 'supply_note'];

    protected $casts = ['quality_ok' => 'boolean'];
}
