<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id_products';

    // Ubah menjadi true jika tabel punya kolom created_at dan updated_at
    public $timestamps = false;

    protected $fillable = [
        'id_users',
        'name_products',
        'target_batch_qty',
        'description',
    ];

    // Bahan-bahan lewat tabel pivot product_recipes
    public function ingredients()
    {
        return $this->belongsToMany(
            Ingredient::class,
            'product_recipes',
            'id_products',
            'id_ingredients',
            'id_products',
            'id_ingredients'
        )->withPivot('qty_used');
    }

    // Baris-baris resep (model ProductRecipe)
    public function recipes()
    {
        return $this->hasMany(ProductRecipe::class, 'id_products', 'id_products');
    }

    // Biaya tenaga kerja dan operasional
    public function expenses()
    {
        return $this->hasMany(Expense::class, 'id_products', 'id_products');
    }
}