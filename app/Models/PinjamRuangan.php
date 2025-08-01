<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PinjamRuangan extends Model
{
    use HasFactory;

    protected $table = 'pinjam_ruangans';

    protected $fillable = [
        'nama_ruangan',
        'user_id',
        'hari',
        'tanggal',
        'jam',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
