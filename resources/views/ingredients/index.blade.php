<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/ingredients.css') }}">
    @php
        $m = \App\Models\Ingredient::class;
        // Format angka Indonesia, maksimal 2 desimal
        $angka = fn ($n) => number_format($n, round($n, 2) == round($n) ? 0 : 2, ',', '.');
    @endphp

    {{-- 1. Header dan tombol utama --}}
    <div class="mm-page-head">
        <div>
            <h1>Ingredients</h1>
            <p>Kelola daftar bahan baku, harga beli, dan satuan ukur untuk perhitungan HPP seluruh produk.</p>
        </div>
        @if ($total > 0)
            <a href="{{ route('ingredients.create') }}" class="mm-btn mm-btn-orange">+ Tambah Bahan Baku</a>
        @endif
    </div>

    @if (session('sukses'))
        <p class="mm-alert">{{ session('sukses') }}</p>
    @endif
    @if (session('gagal'))
        <p class="mm-alert mm-alert-gagal">{{ session('gagal') }}</p>
    @endif

    {{-- 2. Kartu ringkasan --}}
    <section class="mm-card mm-stats">
        <div>
            <span>Total Bahan Baku</span>
            <strong>{{ $total }}</strong>
            <small>jenis bahan terdaftar</small>
        </div>
        <div>
            <span>Terakhir Diperbarui</span>
            <strong>{{ $terakhir ?? '-' }}</strong>
            <small>pembaruan data bahan</small>
        </div>
        <div>
            <span>Bahan Terpakai di Resep</span>
            <strong>{{ $terpakai }}</strong>
            <small>sudah terhubung ke produk</small>
        </div>
        <div>
            <span>Bahan Belum Terpakai</span>
            <strong>{{ $belumTerpakai }}</strong>
            <small>belum masuk resep</small>
        </div>
    </section>

    @if ($total === 0)
        {{-- 4. Tampilan jika belum ada data --}}
        <section class="mm-blank">
            <h2>Belum ada bahan baku terdaftar</h2>
            <p>Tambahkan bahan baku beserta harga belinya terlebih dahulu agar bisa dipakai di resep produk.</p>
            <a href="{{ route('ingredients.create') }}" class="mm-btn mm-btn-orange mm-btn-big">+ Tambah Bahan Baku Pertama</a>
        </section>
    @else
        {{-- Pencarian dan filter --}}
        <form method="GET" action="{{ route('ingredients.index') }}" class="mm-filter">
            <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari nama bahan..." aria-label="Cari nama bahan">
            <select name="satuan" aria-label="Filter satuan" onchange="this.form.submit()">
                <option value="">Semua satuan</option>
                @foreach ($m::KELOMPOK_SATUAN as $kunci => $pilihan)
                    <option value="{{ $kunci }}" {{ $kelompok === $kunci ? 'selected' : '' }}>{{ $pilihan[0] }}</option>
                @endforeach
            </select>
            <button type="submit" class="mm-btn mm-btn-white">Cari</button>
        </form>

        {{-- 3. Tabel bahan baku --}}
        <section class="mm-card mm-table-wrap">
            <table class="mm-table">
                <thead>
                    <tr>
                        <th>Nama Bahan</th><th>Harga Beli Kemasan</th><th>Isi / Satuan</th>
                        <th>Harga per Satuan</th><th>Digunakan di Produk</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ingredients as $item)
                        @php
                            [$perSatuan, $dasar] = $item->hargaPerSatuan();
                            $jumlah = $pemakaian[$item->getKey()] ?? 0;
                        @endphp
                        <tr>
                            <td><strong>{{ $item->{$m::NAMA} }}</strong></td>
                            <td>Rp{{ $angka($item->{$m::HARGA}) }}</td>
                            <td>{{ $angka($item->{$m::ISI}) }} {{ $item->{$m::SATUAN} }}</td>
                            <td><strong>Rp{{ $angka($perSatuan) }}</strong> / {{ $dasar }}</td>
                            <td><span class="mm-badge {{ $jumlah ? '' : 'kosong' }}">{{ $jumlah }} produk</span></td>
                            <td class="mm-actions">
                                <a href="{{ route('ingredients.edit', $item) }}" class="mm-btn-sm">Edit</a>
                                <form method="POST" action="{{ route('ingredients.destroy', $item) }}"
                                      onsubmit="return confirm('Hapus bahan baku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="mm-btn-sm mm-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if ($ingredients->isEmpty())
                <p class="mm-nihil">Tidak ada bahan yang cocok. <a href="{{ route('ingredients.index') }}">Tampilkan semua</a></p>
            @endif
        </section>
    @endif
</x-app-layout>
