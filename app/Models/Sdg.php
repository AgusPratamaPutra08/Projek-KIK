<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sdg extends Model
{
    use HasFactory;

    protected $table = 'sdg';
    
    protected $fillable = [
        'judul',
        'deskripsi',
        'isi',
        'gambar',
        'status',
        'nama_sdg',
        'komunitas_asal',
        'media',
        'link_resource',
        'daerah_asal'
    ];

    protected $dates = [
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'media' => 'array',
        'link_resource' => 'array',
    ];

    // Konstanta untuk status
    const STATUS_VALIDASI = 'telah divalidassi'; // Sesuai dengan enum di database
    const STATUS_DIPERBAIKI = 'telah diperbaiki';
    const STATUS_PROSES = 'proses perbaikan';
    const STATUS_BARU = 'permohonan baru';
    const STATUS_ULANG = 'perbaikan ulang';

    // Mutator untuk status
    public function setStatusAttribute($value)
    {
        if (is_null($value)) {
            $this->attributes['status'] = self::STATUS_BARU;
            return;
        }

        $value = strtolower(trim($value));
        switch ($value) {
            case 'telah divalidassi':
            case 'telah divalidasi':
                $this->attributes['status'] = self::STATUS_VALIDASI;
                break;
            case 'telah diperbaiki':
                $this->attributes['status'] = self::STATUS_DIPERBAIKI;
                break;
            case 'proses perbaikan':
                $this->attributes['status'] = self::STATUS_PROSES;
                break;
            case 'perbaikan ulang':
                $this->attributes['status'] = self::STATUS_ULANG;
                break;
            default:
                $this->attributes['status'] = self::STATUS_BARU;
        }
    }

    // Accessor untuk status
    public function getStatusAttribute($value)
    {
        if (is_null($value)) {
            return 'Permohonan Baru';
        }

        $value = strtolower(trim($value));
        switch ($value) {
            case self::STATUS_VALIDASI:
                return 'Telah Divalidasi';
            case self::STATUS_DIPERBAIKI:
                return 'Telah Diperbaiki';
            case self::STATUS_PROSES:
                return 'Proses Perbaikan';
            case self::STATUS_ULANG:
                return 'Perbaikan Ulang';
            default:
                return 'Permohonan Baru';
        }
    }

    // Mendapatkan daftar status yang valid untuk form
    public static function getValidStatuses()
    {
        return [
            self::STATUS_VALIDASI => 'Telah Divalidasi',
            self::STATUS_DIPERBAIKI => 'Telah Diperbaiki',
            self::STATUS_PROSES => 'Proses Perbaikan',
            self::STATUS_BARU => 'Permohonan Baru',
            self::STATUS_ULANG => 'Perbaikan Ulang'
        ];
    }

    // Method untuk mendapatkan status options (konsisten dengan model lain)
    public static function getStatusOptions()
    {
        return [
            'telah divalidassi' => 'Telah Divalidasi',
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
            'telah divalidassi' => 'badge-success',
            'telah diperbaiki' => 'badge-info',
            'proses perbaikan' => 'badge-warning',
            'permohonan baru' => 'badge-primary',
            'perbaikan ulang' => 'badge-danger',
            default => 'badge-secondary'
        };
    }

    // Scope untuk status tertentu
    public function scopeValidasi($query)
    {
        return $query->where('status', self::STATUS_VALIDASI);
    }

    public function scopeDiperbaiki($query)
    {
        return $query->where('status', self::STATUS_DIPERBAIKI);
    }

    public function scopeProses($query)
    {
        return $query->where('status', self::STATUS_PROSES);
    }

    public function scopeBaru($query)
    {
        return $query->where('status', self::STATUS_BARU);
    }

    public function scopeUlang($query)
    {
        return $query->where('status', self::STATUS_ULANG);
    }

    // Method untuk mendapatkan list status (konsisten dengan model lain)
    public static function getStatuses()
    {
        return [
            self::STATUS_VALIDASI,
            self::STATUS_DIPERBAIKI,
            self::STATUS_PROSES,
            self::STATUS_BARU,
            self::STATUS_ULANG
        ];
    }
} 