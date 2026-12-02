<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfitSimulation extends Model
{
    protected $table = 'profit_simulations';
    protected $primaryKey = 'id_simulation';

    protected $fillable = [
        'id_products', 'id_pricing', 'scenario_name', 'simulated_sales_qty',
        'hpp_per_unit', 'selling_price_per_unit', 'channel_fee_per_unit', 'extra_cost',
        'revenue', 'total_hpp', 'total_channel_fee', 'projected_profit', 'net_margin_percent',
    ];

    protected $casts = [
        'hpp_per_unit' => 'decimal:2',
        'selling_price_per_unit' => 'decimal:2',
        'channel_fee_per_unit' => 'decimal:2',
        'extra_cost' => 'decimal:2',
        'revenue' => 'decimal:2',
        'total_hpp' => 'decimal:2',
        'total_channel_fee' => 'decimal:2',
        'projected_profit' => 'decimal:2',
        'net_margin_percent' => 'decimal:2',
    ];

    /** Hitung proyeksi. Selalu dihitung ulang di server, bukan dari nilai kiriman browser. */
    public static function calculate(int $qty, float $hpp, float $price, float $fee, float $extra): array
    {
        $revenue = $price * $qty;
        $totalHpp = $hpp * $qty;
        $totalFee = $fee * $qty;
        $profit = $revenue - ($totalHpp + $totalFee + $extra);

        return [
            'revenue' => round($revenue, 2),
            'total_hpp' => round($totalHpp, 2),
            'total_channel_fee' => round($totalFee, 2),
            'projected_profit' => round($profit, 2),
            'net_margin_percent' => $revenue == 0 ? 0 : round($profit / $revenue * 100, 2),
        ];
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'id_products', 'id_products');
    }

    public function pricing()
    {
        return $this->belongsTo(Pricing::class, 'id_pricing', 'id_pricing');
    }
}
