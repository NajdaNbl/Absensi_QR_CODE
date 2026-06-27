<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kegiatan extends Model
{
    use SoftDeletes;

    protected static function booted()
    {
        static::deleting(function (Kegiatan $kegiatan) {
            $kegiatan->absensis()->delete();
        });

        static::restoring(function (Kegiatan $kegiatan) {
            Absensi::withTrashed()
                ->where('kegiatan_id', $kegiatan->id)
                ->restore();
        });
    }

    protected $fillable = [
        'nama_kegiatan',
        'tanggal',
        'lokasi',
        'deskripsi',
        'batas_absen',
        'qr_token',
    ];

    protected function casts(): array
    {
        return [
            'batas_absen' => 'datetime',
        ];
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    public function isExpired(): bool
    {
        return $this->batas_absen && now()->gt($this->batas_absen);
    }
}
