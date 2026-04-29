<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IndikasiGeografis extends Model
{
    use HasFactory;

    protected $table = 'indikasi_geografis';

    protected $fillable = [
        'no_indikasi_geografis',
        'judul',
        'tgl_pemberian',
        'status',
        'logo',
        'karakteristik',
        'lingkungan',
        'batas_wilayah',
        'nama_pemilik',
        'daerah_asal'
    ];

    protected $casts = [
        'tgl_pemberian' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'didaftar' => 'bg-success',
            'dalam proses' => 'bg-warning text-dark',
            'ditolak' => 'bg-danger',
            'ditarik kembali' => 'bg-secondary',
            'dibatalkan' => 'bg-dark',
            default => 'bg-secondary'
        };
    }
} 