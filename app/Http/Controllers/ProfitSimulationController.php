<?php

namespace App\Http\Controllers;

use App\Models\Pricing;
use App\Models\Product;
use App\Models\ProfitSimulation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfitSimulationController extends Controller
{
    // GET /simulations?product=ID  -> simulations.index
    public function index(Request $request)
    {
        // Hanya produk milik user yang sedang login
        $products = Product::where('id_users', auth()->id())->orderBy('name_products')->get();

        $product = $request->filled('product')
            ? $products->firstWhere('id_products', (int) $request->query('product'))
            : null;
        $product ??= $products->first();

        $pricing = $product
            ? Pricing::where('id_products', $product->id_products)->latest('id_pricing')->first()
            : null;

        $simulations = $product
            ? ProfitSimulation::where('id_products', $product->id_products)->orderByDesc('id_simulation')->get()
            : collect();

        // HPP dan harga jual default diambil dari data pricing terbaru produk
        $defaults = [
            'hpp' => (float) ($pricing->hpp_per_unit ?? 0),
            'price' => (float) ($pricing->recommended_price ?? 0),
        ];

        return view('profit-simulations.index', compact('products', 'product', 'pricing', 'simulations', 'defaults'));
    }

    // POST /simulations  -> simulations.store
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_products' => ['required', 'integer',
                Rule::exists('products', 'id_products')->where('id_users', auth()->id())],
            'id_pricing' => ['nullable', 'integer',
                Rule::exists('pricing', 'id_pricing')->where('id_products', $request->input('id_products'))],
            'scenario_name' => ['nullable', 'string', 'max:100'],
            'simulated_sales_qty' => ['required', 'integer', 'min:1'],
            'hpp_per_unit' => ['required', 'numeric', 'min:0'],
            'selling_price_per_unit' => ['required', 'numeric', 'min:0'],
            'channel_fee_per_unit' => ['nullable', 'numeric', 'min:0'],
            'extra_cost' => ['nullable', 'numeric', 'min:0'],
        ], [
            'simulated_sales_qty.min' => 'Qty simulasi minimal 1 unit.',
            '*.min' => 'Nilai tidak boleh negatif.',
        ]);

        $fee = (float) ($data['channel_fee_per_unit'] ?? 0);
        $extra = (float) ($data['extra_cost'] ?? 0);

        // Selalu dihitung ulang di server, bukan dari angka kiriman browser.
        $result = ProfitSimulation::calculate(
            (int) $data['simulated_sales_qty'],
            (float) $data['hpp_per_unit'],
            (float) $data['selling_price_per_unit'],
            $fee,
            $extra,
        );

        ProfitSimulation::create($result + [
            'id_products' => $data['id_products'],
            'id_pricing' => $data['id_pricing'] ?? null,
            'scenario_name' => $data['scenario_name'] ?: 'Skenario '.now()->format('d/m H:i'),
            'simulated_sales_qty' => $data['simulated_sales_qty'],
            'hpp_per_unit' => $data['hpp_per_unit'],
            'selling_price_per_unit' => $data['selling_price_per_unit'],
            'channel_fee_per_unit' => $fee,
            'extra_cost' => $extra,
        ]);

        return redirect()->route('simulations.index', ['product' => $data['id_products']])
            ->with('status', 'Skenario tersimpan.');
    }

    // DELETE /simulations/{simulation}  -> simulations.destroy
    public function destroy(ProfitSimulation $simulation)
    {
        abort_unless(
            Product::where('id_products', $simulation->id_products)->where('id_users', auth()->id())->exists(),
            403
        );

        $productId = $simulation->id_products;
        $simulation->delete();

        return redirect()->route('simulations.index', ['product' => $productId])
            ->with('status', 'Skenario dihapus.');
    }
}