<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LogPetugas extends Model
{
    use HasFactory;

    protected $fillable = [
        'petugas_id',
        'peminjaman_id',
        'aksi',
        'keterangan',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }
}
