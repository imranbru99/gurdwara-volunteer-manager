<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuruShift extends Model
{
    protected $table = 'guru_shifts';

    protected $fillable = ['volunteer', 'shift_on', 'duty', 'gurdwara_name', 'confirmed', 'hours', 'note'];

    protected $casts = ['shift_on' => 'date', 'confirmed' => 'boolean'];
}
