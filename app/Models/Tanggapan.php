<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    use HasFactory;

    protected $fillable = [
        'pengaduan_id',
        'tgl_tanggapan',
        'tanggapan',
        'status',
    ];

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class, 'pengaduan_id');
    }


    public static function booted()
    {
        static::updated(function($tanggapan) {
            $pengaduan = $tanggapan->pengaduan;
            if ($pengaduan) {
                $pengaduan->update([
                    'status' => $tanggapan->status,
                    'tanggapan' => $tanggapan->tanggapan,
                ]);
            }
        });
    }
}
