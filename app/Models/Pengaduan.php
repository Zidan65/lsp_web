<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $fillable = [
        'tgl_pengaduan',
        'nama_siswa',
        'id_siswa',
        'id_kategori',
        'isi_laporan',
        'tanggapan',
        'foto',
        'status',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class,'id_kategori');
    }

    public function tanggapan()
    {
        return $this->hasOne(Tanggapan::class, 'pengaduan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class,'nis','nis');
    }

    public static function booted()
    {
        static::created(function($pengaduan) {
            $pengaduan->tanggapan()->create([
                'status' => $pengaduan->status ?? 'Menunggu',
                'id_kategori' => $pengaduan->id_kategori,
                'tanggapan' => $pengaduan->tanggapan,
            ]);
        });
    }
}


