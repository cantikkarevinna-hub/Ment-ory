<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Item extends Model
{
    use HasFactory;

    // Menentukan nama tabel yang terhubung
    protected $table = 'items';

    // Kolom yang diizinkan untuk diisi data (Mass Assignment)
    protected $fillable = [
        'nama_barang',
        'no_seri',
        'customer',
        'barcode',
        'jumlah',
        'keterangan',
        'tanggal',
        'status',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}