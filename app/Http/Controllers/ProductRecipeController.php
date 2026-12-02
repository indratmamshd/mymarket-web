<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Product;
use App\Models\ProductRecipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProductRecipeController extends Controller
{
    // Halaman dari menu sidebar: pilih produk yang resepnya mau diatur
    public function pilih()
    {
        $products = Product::where('id_users', Auth::id())
            ->orderBy('name_products')
            ->get();

        $resep = ProductRecipe::with('ingredient')
            ->whereIn(ProductRecipe::PRODUK, $products->modelKeys())
            ->get()
            ->groupBy(ProductRecipe::PRODUK);

        return view('recipes.pilih', compact('products', 'resep'));
    }

    // Resep satu produk
    public function index(Product $product)
    {
        $this->pastikanPemilik($product);

        $recipes = ProductRecipe::with('ingredient')
            ->where(ProductRecipe::PRODUK, $product->getKey())
            ->get();

        $ingredients = Ingredient::where(Ingredient::USER, Auth::id())
            ->orderBy(Ingredient::NAMA)
            ->get();

        // Bahan yang belum masuk resep produk ini (untuk dropdown)
        $tersedia = $ingredients->whereNotIn(Ingredient::ID, $recipes->pluck(ProductRecipe::BAHAN)->all());

        $products = Product::where('id_users', Auth::id())->orderBy('name_products')->get();

        $totalPerUnit = $recipes->sum(fn ($r) => $r->subtotal());
        $totalPerBatch = $totalPerUnit * $product->target_batch_qty;
        $adaCatatan = ProductRecipe::adaCatatan();

        return view('recipes.index', compact(
            'product', 'products', 'recipes', 'ingredients', 'tersedia',
            'totalPerUnit', 'totalPerBatch', 'adaCatatan'
        ));
    }

    public function store(Request $request, Product $product)
    {
        $this->pastikanPemilik($product);

        $data = $request->validate([
            ProductRecipe::BAHAN => [
                'required',
                // Bahan harus milik user sendiri
                Rule::exists(Ingredient::TABEL, Ingredient::ID)->where(Ingredient::USER, Auth::id()),
                // Satu bahan hanya sekali dalam satu resep
                Rule::unique(ProductRecipe::TABEL, ProductRecipe::BAHAN)
                    ->where(ProductRecipe::PRODUK, $product->getKey()),
            ],
        ] + $this->aturanIsian(), [
            ProductRecipe::BAHAN . '.unique' => 'Bahan ini sudah ada di resep. Ubah takarannya di tabel.',
        ]);

        $data[ProductRecipe::PRODUK] = $product->getKey();
        ProductRecipe::create($data);

        return redirect()->route('products.recipes.index', $product)
            ->with('sukses', 'Bahan berhasil ditambahkan ke resep.');
    }

    public function edit(ProductRecipe $recipe)
    {
        $product = $this->produkDari($recipe);
        $adaCatatan = ProductRecipe::adaCatatan();

        return view('recipes.edit', compact('recipe', 'product', 'adaCatatan'));
    }

    public function update(Request $request, ProductRecipe $recipe)
    {
        $product = $this->produkDari($recipe);
        $recipe->update($request->validate($this->aturanIsian()));

        return redirect()->route('products.recipes.index', $product)
            ->with('sukses', 'Takaran berhasil diubah.');
    }

    public function destroy(ProductRecipe $recipe)
    {
        $product = $this->produkDari($recipe);
        $recipe->delete();

        return redirect()->route('products.recipes.index', $product)
            ->with('sukses', 'Bahan dilepas dari resep.');
    }

    private function aturanIsian(): array
    {
        $aturan = [ProductRecipe::TAKARAN => ['required', 'numeric', 'gt:0', 'max:999999']];

        if (ProductRecipe::adaCatatan()) {
            $aturan[ProductRecipe::CATATAN] = ['nullable', 'string', 'max:255'];
        }

        return $aturan;
    }

    private function produkDari(ProductRecipe $recipe): Product
    {
        $product = $recipe->product;
        abort_if($product === null, 404);
        $this->pastikanPemilik($product);

        return $product;
    }

    private function pastikanPemilik(Product $product): void
    {
        abort_unless($product->id_users == Auth::id(), 403);
    }
}
