<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kegiatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'bulan',
        'user_id',
        'status',
        'rencana_kegiatan',
        'is_realized',
        'realized_at',
        'tema',
        'bidang',
        'tanggal_pelaksanaan',
        'tanggal_mulai',
        'tanggal_selesai',
        'waktu_mulai',
        'waktu_selesai',
        'nama_kegiatan',
        'pelaksana',
        'jumlah_peserta',
        'anggaran',
        'foto',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_pelaksanaan' => 'date',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'realized_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(KegiatanPhoto::class);
    }
}

