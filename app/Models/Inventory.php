<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'stock',
        'unit',
        'serial_numbers',
        'photos',
        'condition',
        'tanggal_masuk',
        'tanggal_rusak',
        'tanggal_diperbaiki',
        'tanggal_selesai_diperbaiki',
        'user_id',
    ];

    protected $casts = [
        'serial_numbers' => 'array',
        'photos' => 'array',
        'tanggal_masuk' => 'date',
        'tanggal_rusak' => 'date',
        'tanggal_diperbaiki' => 'date',
        'tanggal_selesai_diperbaiki' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
