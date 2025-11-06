<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModeControl extends Model
{
    use HasFactory;
    protected $table = 'mode_control';
    protected $fillable = [
        'karyawan_id',
        'mode',
    ];
}
