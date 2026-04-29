<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PtModels extends Model
{
    use HasFactory;

    protected $table = 'pt';

    protected $fillable = [
        'judul',
        'gambar',
        'deskripsi',
        'isi',
        'nama_pt',
        'komunitas_asal',
        'status',
        'daerah_asal',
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
}
