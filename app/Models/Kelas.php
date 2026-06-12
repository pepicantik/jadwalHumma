<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $fillable = [
        'nama_kelas',
        'jurusan'
    ];
    
    public function jadwal() {
        return $this->hasMany(Jadwal::class, 'mapel_id');
    }   
}
