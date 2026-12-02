<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/recipes.css') }}">
    <link rel="stylesheet" href="{{ asset('css/expenses.css') }}">
    @php
        $x = \App\Models\Expense::class;
        // Format angka Indonesia, maksimal 2 desimal
        $angka = fn ($n) => number_format($n, round($n, 2) == round($n) ? 0 : 2, ',', '.');
    @endphp

    {{-- Judul dan pindah produk --}}
    <div class="mm-page-head">
        <div>
            <h1>Biaya: {{ $product->name_products }}</h1>
            <p>Biaya di luar bahan baku untuk 1 batch ({{ $angka($jumlahUnit) }} produk).</p>
        </div>
        <select class="mm-ganti" aria-label="Pilih produk" onchange="window.location = this.value">
            @foreach ($products as $p)
                <option value="{{ route('products.expenses.index', $p) }}" {{ $p->getKey() == $product->getKey() ? 'selected' : '' }}>{{ $p->name_products }}</option>
            @endforeach
        </select>
    </div>

    {{-- Navigasi antar modul --}}
    <nav class="mm-nav-modul">
        <a href="{{ route('products.index') }}" class="mm-btn mm-btn-white">← Daftar Produk</a>
        <a href="{{ route('products.recipes.index', $product) }}" class="mm-btn mm-btn-white">Resep Produk</a>
        <span class="mm-btn mm-btn-mati" title="Halaman Pricing belum dibuat">Pricing (segera)</span>
    </nav>

    @if (session('sukses'))
        <p class="mm-alert">{{ session('sukses') }}</p>
    @endif

    {{-- Ringkasan HPP --}}
    <section class="mm-card mm-stats">
        <div>
            <span>Biaya Bahan per Unit</span>
            <strong>Rp{{ $angka($bahanPerUnit) }}</strong>
            <small>dari Product Recipes</small>
        </div>
        <div>
            <span>Biaya Operasional per Unit</span>
            <strong>Rp{{ $angka($biayaPerUnit) }}</strong>
            <small>Rp{{ $angka($totalBiaya) }} ÷ {{ $angka($jumlahUnit) }} produk</small>
        </div>
        <div class="mm-hpp">
            <span>Total HPP per Unit</span>
            <strong>Rp{{ $angka($hppPerUnit) }}</strong>
            <small>bahan + operasional</small>
        </div>
        <div>
            <span>Total HPP per Batch</span>
            <strong>Rp{{ $angka($hppPerBatch) }}</strong>
            <small>untuk {{ $angka($jumlahUnit) }} produk</small>
        </div>
    </section>

    @if ($resepKosong)
        <p class="mm-info">
            Resep produk ini masih kosong, jadi HPP belum memuat biaya bahan.
            <a href="{{ route('products.recipes.index', $product) }}">Susun resep</a>
        </p>
    @endif

    {{-- Form tambah biaya --}}
    <section class="mm-card mm-tambah" id="tambah">
        <div class="mm-tambah-head">
            <h2>Tambah Biaya</h2>
        </div>

        <div class="mm-preset">
            <span>Isian cepat:</span>
            @foreach ($x::PRESET as [$nama, $tipe])
                <button type="button" data-nama="{{ $nama }}" data-tipe="{{ $tipe }}">{{ $nama }}</button>
            @endforeach
        </div>

        <form method="POST" action="{{ route('products.expenses.store', $product) }}" class="mm-baris">
            @csrf
            <label>
                <span>Tipe</span>
                <select name="{{ $x::TIPE }}" id="tipe" required>
                    @foreach ($x::DAFTAR_TIPE as $nilai => $label)
                        <option value="{{ $nilai }}" {{ old($x::TIPE, 'operational') === $nilai ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="lebar">
                <span>Nama Biaya</span>
                <input type="text" name="{{ $x::NAMA }}" id="namaBiaya" value="{{ old($x::NAMA) }}" maxlength="150" required placeholder="Contoh: Gas LPG">
            </label>
            <label>
                <span>Biaya per Batch (Rp)</span>
                <input type="number" name="{{ $x::BIAYA }}" id="biaya" value="{{ old($x::BIAYA) }}" min="0" step="any" required>
            </label>
            <button type="submit" class="mm-btn mm-btn-orange">Tambahkan</button>
        </form>
        @error($x::TIPE) <span class="mm-error">{{ $message }}</span> @enderror
        @error($x::NAMA) <span class="mm-error">{{ $message }}</span> @enderror
        @error($x::BIAYA) <span class="mm-error">{{ $message }}</span> @enderror
        <p class="mm-petunjuk">Untuk biaya per produk, kalikan dulu. Contoh: box Rp1.000 × {{ $angka($jumlahUnit) }} produk = {{ 1000 * $jumlahUnit }}.</p>
    </section>

    @if ($expenses->isEmpty())
        <section class="mm-blank">
            <h2>Belum ada biaya tercatat</h2>
            <p>Catat biaya tenaga kerja dan operasional agar HPP produk lengkap.</p>
            <a href="#tambah" class="mm-btn mm-btn-orange mm-btn-big">+ Tambah Biaya</a>
        </section>
    @else
        <section class="mm-card mm-table-wrap">
            <table class="mm-table">
                <thead>
                    <tr><th>Nama Biaya</th><th>Tipe</th><th>Biaya per Batch</th><th>Biaya per Unit</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($expenses as $expense)
                        <tr>
                            <td><strong>{{ $expense->{$x::NAMA} }}</strong></td>
                            <td><span class="mm-tipe {{ $expense->{$x::TIPE} }}">{{ $x::DAFTAR_TIPE[$expense->{$x::TIPE}] ?? $expense->{$x::TIPE} }}</span></td>
                            <td>Rp{{ $angka($expense->{$x::BIAYA}) }}</td>
                            <td>Rp{{ $angka($expense->{$x::BIAYA} / $jumlahUnit) }}</td>
                            <td>
                                <div class="mm-actions">
                                    <a href="{{ route('expenses.edit', $expense) }}" class="mm-btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('expenses.destroy', $expense) }}"
                                          onsubmit="return confirm('Hapus biaya ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="mm-btn-sm mm-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2">Total biaya operasional</td>
                        <td>Rp{{ $angka($totalBiaya) }}</td>
                        <td colspan="2">Rp{{ $angka($biayaPerUnit) }}</td>
                    </tr>
                </tfoot>
            </table>
        </section>
    @endif

    <script>
        // Tombol isian cepat mengisi nama dan tipe, lalu kursor pindah ke nominal
        document.querySelectorAll('.mm-preset button').forEach((tombol) => {
            tombol.addEventListener('click', () => {
                document.getElementById('namaBiaya').value = tombol.dataset.nama;
                document.getElementById('tipe').value = tombol.dataset.tipe;
                document.getElementById('biaya').focus();
            });
        });
    </script>
</x-app-layout>
