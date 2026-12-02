<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Product;
use App\Models\ProductRecipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
{
    // Halaman dari menu sidebar: pilih produk
    public function pilih()
    {
        $products = Product::where('id_users', Auth::id())
            ->orderBy('name_products')
            ->get();

        $biaya = Expense::whereIn(Expense::PRODUK, $products->modelKeys())
            ->get()
            ->groupBy(Expense::PRODUK);

        return view('expenses.pilih', compact('products', 'biaya'));
    }

    // Biaya satu produk + ringkasan HPP
    public function index(Product $product)
    {
        $this->pastikanPemilik($product);

        $expenses = Expense::where(Expense::PRODUK, $product->getKey())
            ->orderBy(Expense::TIPE)
            ->orderBy(Expense::NAMA)
            ->get();

        $products = Product::where('id_users', Auth::id())->orderBy('name_products')->get();

        // Biaya bahan per unit diambil dari resep
        $resep = ProductRecipe::with('ingredient')
            ->where(ProductRecipe::PRODUK, $product->getKey())
            ->get();

        $jumlahUnit = max((int) $product->target_batch_qty, 1);

        $bahanPerUnit = $resep->sum(fn ($r) => $r->subtotal());
        $totalBiaya = $expenses->sum(fn ($e) => (float) $e->{Expense::BIAYA});
        $biayaPerUnit = $totalBiaya / $jumlahUnit;

        // HPP = bahan + biaya operasional
        $hppPerUnit = $bahanPerUnit + $biayaPerUnit;
        $hppPerBatch = ($bahanPerUnit * $jumlahUnit) + $totalBiaya;

        return view('expenses.index', compact(
            'product', 'products', 'expenses', 'jumlahUnit', 'bahanPerUnit',
            'totalBiaya', 'biayaPerUnit', 'hppPerUnit', 'hppPerBatch'
        ) + ['resepKosong' => $resep->isEmpty()]);
    }

    public function store(Request $request, Product $product)
    {
        $this->pastikanPemilik($product);

        $data = $this->validasi($request);
        $data[Expense::PRODUK] = $product->getKey();

        Expense::create($data);

        return redirect()->route('products.expenses.index', $product)
            ->with('sukses', 'Biaya berhasil ditambahkan.');
    }

    public function edit(Expense $expense)
    {
        $product = $this->produkDari($expense);

        return view('expenses.edit', compact('expense', 'product'));
    }

    public function update(Request $request, Expense $expense)
    {
        $product = $this->produkDari($expense);
        $expense->update($this->validasi($request));

        return redirect()->route('products.expenses.index', $product)
            ->with('sukses', 'Biaya berhasil diubah.');
    }

    public function destroy(Expense $expense)
    {
        $product = $this->produkDari($expense);
        $expense->delete();

        return redirect()->route('products.expenses.index', $product)
            ->with('sukses', 'Biaya berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            Expense::TIPE  => ['required', Rule::in(array_keys(Expense::DAFTAR_TIPE))],
            Expense::NAMA  => ['required', 'string', 'max:150'],
            Expense::BIAYA => ['required', 'numeric', 'min:0', 'max:99999999'],
        ]);
    }

    private function produkDari(Expense $expense): Product
    {
        $product = $expense->product;
        abort_if($product === null, 404);
        $this->pastikanPemilik($product);

        return $product;
    }

    private function pastikanPemilik(Product $product): void
    {
        abort_unless($product->id_users == Auth::id(), 403);
    }
}
