<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class ProductRecipe extends Model
{
    // ===== SESUAIKAN dengan nama kolom tabel product_recipes =====
    const TABEL   = 'product_recipes';
    const ID      = 'id_product_recipes';
    const PRODUK  = 'id_products';
    const BAHAN   = 'id_ingredients';
    const TAKARAN = 'qty_used';   // takaran untuk 1 unit produk
    const CATATAN = 'note';       // opsional, otomatis disembunyikan jika tidak ada
    // =============================================================

    protected $table = self::TABEL;
    protected $primaryKey = self::ID;
    protected $fillable = [self::PRODUK, self::BAHAN, self::TAKARAN, self::CATATAN];

    // Isi created_at dan updated_at hanya jika kolomnya ada
    public function usesTimestamps()
    {
        return Schema::hasColumn(self::TABEL, 'created_at')
            && Schema::hasColumn(self::TABEL, 'updated_at');
    }

    public static function adaCatatan(): bool
    {
        return Schema::hasColumn(self::TABEL, self::CATATAN);
    }

    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class, self::BAHAN, Ingredient::ID);
    }

    public function product()
    {
        return $this->belongsTo(Product::class, self::PRODUK, 'id_products');
    }

    // Subtotal = takaran x harga per satuan bahan (selalu memakai harga terbaru)
    public function subtotal(): float
    {
        if (! $this->ingredient) {
            return 0;
        }

        return (float) $this->{self::TAKARAN} * $this->ingredient->hargaPerSatuan()[0];
    }
}