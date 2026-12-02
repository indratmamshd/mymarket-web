<?php

namespace App\Http\Controllers;

use App\Models\Pricing;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PricingController extends Controller
{
    // Batas margin (dari HPP) yang dianggap sehat. Silakan sesuaikan.
    private const MARGIN_SEHAT = 30;

    // GET pricing (dari menu sidebar)
    public function pilih()
    {
        $product = Product::where('id_users', auth()->id())->first();

        if (! $product) {
            return redirect()->route('products.create');
        }

        return redirect()->route('products.pricing.show', $product);
    }

    // GET products/{product}/pricing
    public function show(Product $product)
    {
        $this->cekPemilik($product);

        return view('pricing.show', [
            'product'     => $product,
            'pricing'     => $product->pricing,
            'modal'       => $this->hitungModal($product),
            'marginSehat' => self::MARGIN_SEHAT,
            'daftar'      => Product::where('id_users', auth()->id())->get(),
        ]);
    }

    // POST products/{product}/pricing
    public function store(Request $request, Product $product)
    {
        $this->cekPemilik($product);

        $validated = $request->validate([
            'selling_price' => 'required|numeric|min:1|max:999999999',
        ]);

        $modal = $this->hitungModal($product);
        $hpp   = round($modal['hpp_per_unit'], 2);
        $harga = round((float) $validated['selling_price'], 2);

        if ($hpp <= 0) {
            throw ValidationException::withMessages([
                'selling_price' => 'HPP masih Rp0. Lengkapi resep, biaya, dan target produksi dulu.',
            ]);
        }

        if ($harga < $hpp) {
            throw ValidationException::withMessages([
                'selling_price' => 'Harga jual di bawah HPP (rugi), jadi tidak disimpan.',
            ]);
        }

        $profitPerUnit = $harga - $hpp;
        $margin        = $profitPerUnit / $hpp * 100;

     if ($margin > 99999999.99) {
            throw ValidationException::withMessages([
                'selling_price' => 'Margin lebih dari 999,99%. Periksa lagi harga jualnya.',
            ]);
        }

        Pricing::updateOrCreate(
            ['id_products' => $product->id_products],
            [
                'total_hpp'           => round($modal['total_hpp'], 2),
                'hpp_per_unit'        => $hpp,
                'margin_percent'      => round($margin, 2),
                'recommended_price'   => $harga, // harga jual yang dipakai
                'simulated_sales_qty' => $modal['qty_batch'],
                'projected_profit'    => round($profitPerUnit * $modal['qty_batch'], 2),
            ]
        );

        return redirect()
            ->route('products.pricing.show', $product)
            ->with('success', 'Harga disimpan. Produk siap disimulasikan.');
    }

    private function cekPemilik(Product $product): void
    {
        abort_if($product->id_users != auth()->id(), 403);
    }

    // Resep dan biaya dihitung per 1 batch, lalu dibagi target produksi
    private function hitungModal(Product $product): array
    {
        $product->load('ingredients', 'expenses');

        $totalBahan = $product->ingredients->sum(
            fn ($i) => $i->purchase_qty > 0
                ? $i->purchase_price / $i->purchase_qty * $i->pivot->qty_used
                : 0
        );

        $totalOperasional = $product->expenses->sum('cost');
        $qty              = (int) $product->target_batch_qty;

        $bahanPerUnit       = $qty > 0 ? $totalBahan / $qty : 0;
        $operasionalPerUnit = $qty > 0 ? $totalOperasional / $qty : 0;

        return [
            'qty_batch'            => $qty,
            'total_bahan'          => $totalBahan,
            'total_operasional'    => $totalOperasional,
            'total_hpp'            => $totalBahan + $totalOperasional,
            'bahan_per_unit'       => $bahanPerUnit,
            'operasional_per_unit' => $operasionalPerUnit,
            'hpp_per_unit'         => $bahanPerUnit + $operasionalPerUnit,
        ];
    }
}