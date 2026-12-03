<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicBackupDiary extends Model
{
    protected $table = 'b0324_diary';

    protected $fillable = ['witness_name', 'minutes_spent', 'next_step', 'diary_note', 'happened_at', 'closed_flag'];

    protected $casts = ['happened_at' => 'datetime', 'closed_flag' => 'boolean'];
}
