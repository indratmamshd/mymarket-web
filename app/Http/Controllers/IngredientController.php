<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class IngredientController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));
        $kelompok = (string) $request->query('satuan');

        // Semua bahan milik user (untuk kartu ringkasan)
        $milikUser = Ingredient::where(Ingredient::USER, Auth::id());
        $total = (clone $milikUser)->count();

        // Bahan untuk tabel (mengikuti pencarian dan filter)
        $query = clone $milikUser;

        if ($cari !== '') {
            $query->where(Ingredient::NAMA, 'like', '%' . $cari . '%');
        }

        if (isset(Ingredient::KELOMPOK_SATUAN[$kelompok])) {
            $query->whereIn(Ingredient::SATUAN, Ingredient::KELOMPOK_SATUAN[$kelompok][1]);
        }

        $ingredients = $query->orderBy(Ingredient::NAMA)->get();

        // [id bahan => jumlah produk yang memakainya]
        $pemakaian = $this->pemakaian((clone $milikUser)->pluck(Ingredient::ID)->all());
        $terpakai = $pemakaian->count();
        $belumTerpakai = $total - $terpakai;

        // Tanggal pembaruan terakhir (jika kolom updated_at ada)
        $terakhir = null;
        if (Schema::hasColumn(Ingredient::TABEL, 'updated_at')) {
            $tanggal = (clone $milikUser)->max('updated_at');
            $terakhir = $tanggal ? Carbon::parse($tanggal)->locale('id')->translatedFormat('d M Y') : null;
        }

        return view('ingredients.index', compact(
            'ingredients', 'total', 'terakhir', 'terpakai',
            'belumTerpakai', 'pemakaian', 'cari', 'kelompok'
        ));
    }

    public function create()
    {
        return view('ingredients.create');
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data[Ingredient::USER] = Auth::id();

        Ingredient::create($data);

        return redirect()->route('ingredients.index')->with('sukses', 'Bahan baku berhasil ditambahkan.');
    }

    public function edit(Ingredient $ingredient)
    {
        $this->pastikanPemilik($ingredient);

        return view('ingredients.edit', compact('ingredient'));
    }

    public function update(Request $request, Ingredient $ingredient)
    {
        $this->pastikanPemilik($ingredient);
        $ingredient->update($this->validasi($request));

        return redirect()->route('ingredients.index')->with('sukses', 'Bahan baku berhasil diperbarui.');
    }

    public function destroy(Ingredient $ingredient)
    {
        $this->pastikanPemilik($ingredient);

        // Bahan yang masih dipakai di resep tidak boleh dihapus
        if ($this->pemakaian([$ingredient->getKey()])->isNotEmpty()) {
            return redirect()->route('ingredients.index')
                ->with('gagal', 'Bahan masih dipakai di resep produk, jadi tidak bisa dihapus.');
        }

        $ingredient->delete();

        return redirect()->route('ingredients.index')->with('sukses', 'Bahan baku berhasil dihapus.');
    }

    private function pemakaian(array $idBahan)
    {
        if (! Schema::hasTable(Ingredient::RESEP_TABEL)) {
            return collect();
        }

        return DB::table(Ingredient::RESEP_TABEL)
            ->whereIn(Ingredient::RESEP_BAHAN, $idBahan)
            ->select(Ingredient::RESEP_BAHAN . ' as id_bahan')
            ->selectRaw('COUNT(DISTINCT ' . Ingredient::RESEP_PRODUK . ') as jumlah')
            ->groupBy(Ingredient::RESEP_BAHAN)
            ->pluck('jumlah', 'id_bahan');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            Ingredient::NAMA   => ['required', 'string', 'max:150'],
            Ingredient::HARGA  => ['required', 'numeric', 'min:0', 'max:999999999'],
            Ingredient::ISI    => ['required', 'numeric', 'gt:0', 'max:999999999'],
            Ingredient::SATUAN => ['required', Rule::in(array_keys(Ingredient::DAFTAR_SATUAN))],
        ]);
    }

    private function pastikanPemilik(Ingredient $ingredient): void
    {
        abort_unless($ingredient->{Ingredient::USER} == Auth::id(), 403);
    }
}
