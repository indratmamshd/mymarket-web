<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pricing extends Model
{
    protected $table = 'pricing';
    protected $primaryKey = 'id_pricing';
    public $timestamps = false;

    protected $fillable = [
        'id_products',
        'total_hpp',
        'hpp_per_unit',
        'margin_percent',
        'recommended_price',
        'simulated_sales_qty',
        'projected_profit',
    ];

    protected $casts = [
        'total_hpp'           => 'decimal:2',
        'hpp_per_unit'        => 'decimal:2',
        'margin_percent'      => 'decimal:2',
        'recommended_price'   => 'decimal:2',
        'simulated_sales_qty' => 'integer',
        'projected_profit'    => 'decimal:2',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'id_products', 'id_products');
    }
}