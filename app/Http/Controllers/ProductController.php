<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('id_users', Auth::id())
            ->orderByDesc('id_products')
            ->get();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['id_users'] = Auth::id();

        Product::create($data);

        return redirect()->route('products.index')->with('sukses', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $this->pastikanPemilik($product);

        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $this->pastikanPemilik($product);
        $product->update($this->validasi($request));

        return redirect()->route('products.index')->with('sukses', 'Produk berhasil diubah.');
    }

    public function destroy(Product $product)
    {
        $this->pastikanPemilik($product);
        $product->delete();

        return redirect()->route('products.index')->with('sukses', 'Produk berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'name_products'    => ['required', 'string', 'max:150'],
            'target_batch_qty' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'description'      => ['nullable', 'string'],
        ]);
    }

    // User hanya boleh mengubah produk miliknya sendiri
    private function pastikanPemilik(Product $product): void
    {
        abort_unless($product->id_users == Auth::id(), 403);
    }
}
