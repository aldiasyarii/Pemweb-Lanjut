<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'produk'; // Nama tabel di database
    protected $primaryKey = 'id'; // Primary key default: 'id'

    // Kolom yang boleh diisi secara mass-assignment
    protected $fillable = [
        'name',
        'id_kategori',
        'qty',
        'harga_beli',
        'harga_jual',
    ];

    /**
     * Relasi ke tabel kategori
     * Satu barang punya satu kategori
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }
}
