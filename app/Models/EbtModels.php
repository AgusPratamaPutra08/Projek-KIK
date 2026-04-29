<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EbtModels extends Model
{
    use HasFactory;

    protected $table = 'ebt';

    protected $fillable = [
        'judul',
        'deskripsi',
        'isi',
        'gambar',
        'status',
        'daerah_asal',
        'nama_ki_komunal',
        'komunitas_asal',
        'media',
        'link_resource'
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
    const STATUS_TELAH_DIVALIDASI = 'Telah Divalidasi';
    const STATUS_TELAH_DIPERBAIKI = 'Telah Diperbaiki';
    const STATUS_PERMOHONAN_BARU = 'Permohonan Baru';
    const STATUS_PROSES_PERBAIKAN = 'Proses Perbaikan';
    const STATUS_DITOLAK = 'Ditolak';
    const STATUS_BELUM_DIVALIDASI = 'Belum Divalidasi';
    const STATUS_PERBAIKAN_ULANG = 'Perbaikan Ulang';
    /**
     * Get all available status options
     */
    public static function getStatusOptions()
    {
        return [
            self::STATUS_TELAH_DIVALIDASI => 'Telah Divalidasi',
            self::STATUS_TELAH_DIPERBAIKI => 'Telah Diperbaiki',
            self::STATUS_PERMOHONAN_BARU => 'Permohonan Baru',
            self::STATUS_PROSES_PERBAIKAN => 'Proses Perbaikan',
            self::STATUS_DITOLAK => 'Ditolak',
            self::STATUS_BELUM_DIVALIDASI => 'Belum Divalidasi',
            self::STATUS_PERBAIKAN_ULANG => 'Perbaikan Ulang',
        ];
    }

    /**
     * Get status badge class for styling
     */
    public function getStatusBadgeClass()
    {
        return match($this->status) {
            self::STATUS_TELAH_DIVALIDASI => 'badge-success',
            self::STATUS_TELAH_DIPERBAIKI => 'badge-info',
            self::STATUS_PERMOHONAN_BARU => 'badge-primary',
            self::STATUS_PROSES_PERBAIKAN => 'badge-warning',
            self::STATUS_DITOLAK => 'badge-danger',
            self::STATUS_BELUM_DIVALIDASI => 'badge-secondary',
            self::STATUS_PERBAIKAN_ULANG => 'badge-warning',
            default => 'badge-secondary'
        };
    }

    /**
     * Set default values for attributes
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Set default status jika kosong
            if (empty($model->status)) {
                $model->status = self::STATUS_BELUM_DIVALIDASI;
            }
            
            // Validasi nilai status
            $allowedStatuses = [
                self::STATUS_TELAH_DIVALIDASI,
                self::STATUS_TELAH_DIPERBAIKI,
                self::STATUS_PERMOHONAN_BARU,
                self::STATUS_PROSES_PERBAIKAN,
                self::STATUS_DITOLAK,
                self::STATUS_BELUM_DIVALIDASI,
                self::STATUS_PERBAIKAN_ULANG
            ];
            
            if (!in_array($model->status, $allowedStatuses)) {
                $model->status = self::STATUS_BELUM_DIVALIDASI;
            }
            
            // Set default nama_ki_komunal
            if (empty($model->nama_ki_komunal)) {
                $model->nama_ki_komunal = $model->judul;
            }
            
            // Set default komunitas_asal
            if (empty($model->komunitas_asal)) {
                $model->komunitas_asal = '-';
            }
        });

        static::updating(function ($model) {
            // Validasi nilai status saat update
            $allowedStatuses = [
                self::STATUS_TELAH_DIVALIDASI,
                self::STATUS_TELAH_DIPERBAIKI,
                self::STATUS_PERMOHONAN_BARU,
                self::STATUS_PROSES_PERBAIKAN,
                self::STATUS_DITOLAK,
                self::STATUS_BELUM_DIVALIDASI,
                self::STATUS_PERBAIKAN_ULANG
            ];
            
            if (!in_array($model->status, $allowedStatuses)) {
                $model->status = self::STATUS_BELUM_DIVALIDASI;
            }
        });
    }

    /**
     * Accessor untuk status yang lebih user-friendly
     */
    public function getStatusLabelAttribute()
    {
        $labels = self::getStatusOptions();
        return $labels[$this->status] ?? $this->status;
    }
}