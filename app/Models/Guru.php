<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $fillable = [
        'nama_guru',
        'nip',
        'jenis_kelamin',
        'no_telp'
    ];
    public function jadwal() {
        return $this->hasMany(Jadwal::class, 'guru_id');
    }
}
