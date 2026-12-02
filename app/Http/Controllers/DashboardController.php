<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $milikUser = Product::where('id_users', Auth::id());
        $totalProduk = (clone $milikUser)->count();
        $produkTerbaru = (clone $milikUser)->orderByDesc('id_products')->take(5)->get();

        $jam = now('Asia/Jakarta')->hour;
        $waktu = match (true) {
            $jam >= 4 && $jam < 11  => 'pagi',
            $jam >= 11 && $jam < 15 => 'siang',
            $jam >= 15 && $jam < 18 => 'sore',
            default                 => 'malam',
        };

        // SEMENTARA: ganti dengan query setelah fitur terkait selesai
        $totalBahan = 0;
        $rataMargin = 0;
        $estimasiUntung = 0;

        $tahap = [
            ['nama' => 'Draft Produk',         'warna' => '#555a66', 'jumlah' => $totalProduk],
            ['nama' => 'Resep & Biaya Terisi', 'warna' => '#e8890c', 'jumlah' => 0],
            ['nama' => 'HPP Terhitung',        'warna' => '#3f8f3f', 'jumlah' => 0],
            ['nama' => 'Siap Dihitung',        'warna' => '#2f74c0', 'jumlah' => 0],
        ];

        return view('dashboard', compact(
            'waktu', 'totalProduk', 'produkTerbaru', 'totalBahan',
            'rataMargin', 'estimasiUntung', 'tahap'
        ));
    }
}
