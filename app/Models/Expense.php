<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    // Nama tabel dan kolom (sesuai DESCRIBE expenses)
    const TABEL  = 'expenses';
    const ID     = 'id_expenses';
    const PRODUK = 'id_products';
    const TIPE   = 'type';        // enum: labor, operational
    const NAMA   = 'name_type';
    const BIAYA  = 'cost';        // biaya untuk 1 batch produksi

    // nilai di database => label di halaman
    const DAFTAR_TIPE = [
        'labor'       => 'Tenaga Kerja',
        'operational' => 'Operasional',
    ];

    // Tombol isian cepat: [nama biaya, tipe]
    const PRESET = [
        ['Tenaga Kerja', 'labor'],
        ['Kemasan Box',  'operational'],
        ['Stiker',       'operational'],
        ['Gas LPG',      'operational'],
        ['Listrik',      'operational'],
    ];

    protected $table = self::TABEL;
    protected $primaryKey = self::ID;
    public $timestamps = false;
    protected $fillable = [self::PRODUK, self::TIPE, self::NAMA, self::BIAYA];

    public function product()
    {
        return $this->belongsTo(Product::class, self::PRODUK, 'id_products');
    }
}
