<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;
    protected $table = 'karyawan';
    protected $fillable = [
        'nama',
        'alamat',
        'tanggal_lahir',
        'nip',
        'jabatan',
        'jenis_kelamin'
    ];
}
