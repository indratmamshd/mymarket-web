<?php

namespace App\Services;

class ProfitSimulationService
{
    /**
     * Hitung semua kolom turunan dari input skenario.
     * Dipanggil di backend saat simpan/update, bukan input manual dari user.
     */
    public function calculate(array $in): array
    {
        $qty   = (int) $in['simulated_sales_qty'];
        $hpp   = (float) $in['hpp_per_unit'];
        $price = (float) $in['selling_price_per_unit'];
        $fee   = (float) ($in['channel_fee_per_unit'] ?? 0);
        $extra = (float) ($in['extra_cost'] ?? 0);

        $revenue   = round($price * $qty, 2);
        $totalHpp  = round($hpp * $qty, 2);
        $totalFee  = round($fee * $qty + $extra, 2);
        $profit    = round($revenue - $totalHpp - $totalFee, 2);
        $margin    = $revenue > 0 ? round($profit / $revenue * 100, 2) : null;

        return [
            'revenue'            => $revenue,
            'total_hpp'          => $totalHpp,
            'total_channel_fee'  => $totalFee,
            'projected_profit'   => $profit,
            'net_margin_percent' => $margin,
        ];
    }

    /**
     * Qty minimum agar balik modal (atau capai target laba).
     * Biaya tetap = extra_cost skenario. Null jika kontribusi per unit <= 0
     * (harga tidak menutup HPP + potongan, jadi tidak akan pernah BEP).
     */
    public function breakEvenQty(array $in, float $targetProfit = 0): ?int
    {
        $contribution = (float) $in['selling_price_per_unit']
            - (float) $in['hpp_per_unit']
            - (float) ($in['channel_fee_per_unit'] ?? 0);

        if ($contribution <= 0) {
            return null;
        }

        $fixed = (float) ($in['extra_cost'] ?? 0) + $targetProfit;

        return (int) ceil($fixed / $contribution);
    }
}