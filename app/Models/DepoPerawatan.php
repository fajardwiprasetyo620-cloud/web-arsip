<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepoPerawatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'ruangan',
        'jenis_perawatan',
        'tanggal_pelaksanaan',
        'jadwal_berikutnya',
        'pelaksana',
        'petugas_pengawas',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_pelaksanaan' => 'date',
        'jadwal_berikutnya' => 'date',
    ];

    /**
     * Hitung sisa hari menuju jadwal berikutnya.
     * Negatif berarti sudah lewat jadwal (perlu segera dilaksanakan).
     */
    public function getSisaHariAttribute(): int
    {
        if (! $this->jadwal_berikutnya) {
            return 0;
        }

        return (int) now()->startOfDay()->diffInDays(Carbon::parse($this->jadwal_berikutnya)->startOfDay(), false);
    }

    public function getStatusJadwalLabelAttribute(): string
    {
        $sisa = $this->sisa_hari;

        if ($sisa < 0) {
            return 'Lewat Jadwal (' . abs($sisa) . ' Hari)';
        } elseif ($sisa === 0) {
            return 'Hari Ini';
        } elseif ($sisa <= 14) {
            return $sisa . ' Hari Lagi (Mendekati)';
        }

        return $sisa . ' Hari Lagi';
    }

    public function getStatusJadwalBadgeAttribute(): string
    {
        $sisa = $this->sisa_hari;

        if ($sisa < 0) {
            return 'bg-rose-50 text-rose-700 border-rose-200';
        } elseif ($sisa <= 14) {
            return 'bg-amber-50 text-amber-700 border-amber-200';
        }

        return 'bg-emerald-50 text-emerald-700 border-emerald-200';
    }
}
