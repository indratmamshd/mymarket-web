<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Ingredient extends Model
{
    // ===== SESUAIKAN dengan nama tabel dan kolom di database =====
    const TABEL  = 'ingredients';
    const ID     = 'id_ingredients';
    const USER   = 'id_users';
    const NAMA   = 'name_ingredients';
    const HARGA  = 'purchase_price';   // harga beli satu kemasan
    const ISI    = 'purchase_qty';     // isi satu kemasan
    const SATUAN = 'unit';             // gram, kg, ml, liter, pcs, pack

    const RESEP_TABEL  = 'product_recipes';
    const RESEP_BAHAN  = 'id_ingredients';
    const RESEP_PRODUK = 'id_products';
    // =============================================================

    // satuan => [satuan dasar, faktor konversi]
    const DAFTAR_SATUAN = [
        'gram'  => ['gram', 1],
        'kg'    => ['gram', 1000],
        'ml'    => ['ml', 1],
        'liter' => ['ml', 1000],
        'pcs'   => ['pcs', 1],
        'pack'  => ['pack', 1],
    ];

    // Pilihan pada filter satuan
    const KELOMPOK_SATUAN = [
        'berat'  => ['Gram/Kg', ['gram', 'kg']],
        'volume' => ['Ml/Liter', ['ml', 'liter']],
        'buah'   => ['Pcs/Pack', ['pcs', 'pack']],
    ];

    protected $table = self::TABEL;
    protected $primaryKey = self::ID;
    protected $fillable = [self::USER, self::NAMA, self::HARGA, self::ISI, self::SATUAN];

    // Isi created_at dan updated_at hanya jika kolomnya ada
    public function usesTimestamps()
    {
        return Schema::hasColumn(self::TABEL, 'created_at')
            && Schema::hasColumn(self::TABEL, 'updated_at');
    }

    // Contoh: Rp28.000 / 500 gram = [56, 'gram']
    public function hargaPerSatuan(): array
    {
        $satuan = $this->{self::SATUAN};
        [$dasar, $faktor] = self::DAFTAR_SATUAN[$satuan] ?? [$satuan, 1];
        $isi = (float) $this->{self::ISI} * $faktor;

        return [$isi > 0 ? (float) $this->{self::HARGA} / $isi : 0, $dasar];
    }

    public function products()
{
    return $this->belongsToMany(
        Product::class,
        'product_recipes',
        'id_ingredients',
        'id_products',
        'id_ingredients',
        'id_products'
    );
}
}
