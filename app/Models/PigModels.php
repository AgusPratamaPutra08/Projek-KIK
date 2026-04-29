<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PigModels extends Model
{
    use HasFactory;

    protected $table = 'pig';
    
    protected $fillable = [
        'judul',
        'nama_pig',
        'komunitas_asal',
        'daerah_asal',
        'deskripsi',
        'isi',
        'gambar',
        'status',
        'media',
        'link_resource',
    ];

    protected $dates = [
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'media' => 'array',
        'link_resource' => 'array',
    ];

    // Status constants
    const STATUS_VALIDASI = 'telah divalidasi';
    const STATUS_DIPERBAIKI = 'telah diperbaiki';
    const STATUS_PROSES_PERBAIKAN = 'proses perbaikan';
    const STATUS_PERMOHONAN_BARU = 'permohonan baru';
    const STATUS_PERBAIKAN_ULANG = 'perbaikan ulang';

    // Get list of available statuses
    public static function getStatuses()
    {
        return [
            self::STATUS_VALIDASI,
            self::STATUS_DIPERBAIKI,
            self::STATUS_PROSES_PERBAIKAN,
            self::STATUS_PERMOHONAN_BARU,
            self::STATUS_PERBAIKAN_ULANG
        ];
    }

    public static function getStatusOptions() {
        return [
            'telah divalidasi' => 'Telah Divalidasi',
            'telah diperbaiki' => 'Telah Diperbaiki',
            'proses perbaikan' => 'Proses Perbaikan',
            'permohonan baru' => 'Permohonan Baru',
            'perbaikan ulang' => 'Perbaikan Ulang',
        ];
    }

    // Accessor for status badge class
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'telah divalidasi' => 'badge-success',
            'telah diperbaiki' => 'badge-info',
            'proses perbaikan' => 'badge-warning',
            'permohonan baru' => 'badge-primary',
            'perbaikan ulang' => 'badge-danger',
            default => 'badge-secondary'
        };
    }
} 