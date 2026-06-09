<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['nama_produk', 'deskripsi', 'kategori', 'harga_sewa', 'stok', 'gambar', 'link_akses'])]
class Produk extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'harga_sewa' => 'decimal:2',
            'stok' => 'integer',
        ];
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class, 'product_id');
    }

    public function detailPeminjamans()
    {
        return $this->hasMany(DetailPeminjaman::class, 'product_id');
    }
}
