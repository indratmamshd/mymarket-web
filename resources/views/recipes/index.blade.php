<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/recipes.css') }}">
    @php
        $r = \App\Models\ProductRecipe::class;
        $b = \App\Models\Ingredient::class;
        // Format angka Indonesia, maksimal 2 desimal
        $angka = fn ($n) => number_format($n, round($n, 2) == round($n) ? 0 : 2, ',', '.');
    @endphp

    {{-- Judul dan pindah produk --}}
    <div class="mm-page-head">
        <div>
            <h1>Resep: {{ $product->name_products }}</h1>
            <p>Bahan dan takaran yang dibutuhkan untuk membuat 1 produk.</p>
        </div>
        <select class="mm-ganti" aria-label="Pilih produk" onchange="window.location = this.value">
            @foreach ($products as $p)
                <option value="{{ route('products.recipes.index', $p) }}" {{ $p->getKey() == $product->getKey() ? 'selected' : '' }}>{{ $p->name_products }}</option>
            @endforeach
        </select>
    </div>

    @if (session('sukses'))
        <p class="mm-alert">{{ session('sukses') }}</p>
    @endif
    
<p><a href="{{ route('products.expenses.index', $product) }}" class="mm-btn mm-btn-white">Lanjut ke Expenses →</a></p>

    {{-- Ringkasan modal bahan --}}
    <section class="mm-card mm-stats">
        <div>
            <span>Total Biaya Bahan</span>
            <strong>Rp{{ $angka($totalPerUnit) }}</strong>
            <small>per 1 produk</small>
        </div>
        <div>
            <span>Jumlah Bahan Terpakai</span>
            <strong>{{ $recipes->count() }}</strong>
            <small>jenis bahan di resep</small>
        </div>
        <div>
            <span>Hasil per Batch</span>
            <strong>{{ number_format($product->target_batch_qty, 0, ',', '.') }}</strong>
            <small>produk per produksi</small>
        </div>
        <div>
            <span>Biaya Bahan per Batch</span>
            <strong>Rp{{ $angka($totalPerBatch) }}</strong>
            <small>biaya per produk × hasil per batch</small>
        </div>
    </section>

    {{-- Form tambah bahan --}}
    <section class="mm-card mm-tambah" id="tambah">
        <div class="mm-tambah-head">
            <h2>Tambah Bahan ke Resep</h2>
            <a href="{{ route('ingredients.create') }}" class="mm-link">+ Bahan Baru ke Ingredients</a>
        </div>

        @if ($ingredients->isEmpty())
            <p class="mm-muted">Belum ada bahan baku. Tambahkan dulu di menu Ingredients.</p>
        @elseif ($tersedia->isEmpty())
            <p class="mm-muted">Semua bahan baku sudah masuk ke resep ini.</p>
        @else
            <form method="POST" action="{{ route('products.recipes.store', $product) }}" class="mm-baris">
                @csrf
                <label class="lebar">
                    <span>Pilih Bahan Baku</span>
                    <select name="{{ $r::BAHAN }}" id="bahan" required>
                        <option value="" data-satuan="">-- pilih bahan --</option>
                        @foreach ($tersedia as $item)
                            @php
                                [$harga, $dasar] = $item->hargaPerSatuan();
                            @endphp
                            <option value="{{ $item->getKey() }}" data-satuan="{{ $dasar }}" {{ old($r::BAHAN) == $item->getKey() ? 'selected' : '' }}>
                                {{ $item->{$b::NAMA} }} (Rp{{ $angka($harga) }} / {{ $dasar }})
                            </option>
                        @endforeach
                    </select>
                </label>
                <label>
                    <span>Takaran <em id="satuan"></em></span>
                    <input type="number" name="{{ $r::TAKARAN }}" value="{{ old($r::TAKARAN) }}" min="0" step="any" required>
                </label>
                @if ($adaCatatan)
                    <label class="lebar">
                        <span>Catatan (opsional)</span>
                        <input type="text" name="{{ $r::CATATAN }}" value="{{ old($r::CATATAN) }}" maxlength="255" placeholder="Contoh: untuk isian">
                    </label>
                @endif
                <button type="submit" class="mm-btn mm-btn-orange">Tambahkan</button>
            </form>
            @error($r::BAHAN) <span class="mm-error">{{ $message }}</span> @enderror
            @error($r::TAKARAN) <span class="mm-error">{{ $message }}</span> @enderror
        @endif
    </section>

    @if ($recipes->isEmpty())
        <section class="mm-blank">
            <h2>Resep produk ini masih kosong</h2>
            <p>Pilih bahan dari Ingredients untuk mulai menghitung HPP.</p>
            @if ($ingredients->isEmpty())
                <a href="{{ route('ingredients.create') }}" class="mm-btn mm-btn-orange mm-btn-big">+ Tambah Bahan Baku</a>
            @else
                <a href="#tambah" class="mm-btn mm-btn-orange mm-btn-big">+ Tambah Bahan</a>
            @endif
        </section>
    @else
        {{-- Tabel komposisi resep --}}
        <section class="mm-card mm-table-wrap">
            <table class="mm-table">
                <thead>
                    <tr><th>Nama Bahan</th><th>Harga Master Bahan</th><th>Takaran Resep</th><th>Subtotal Biaya</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($recipes as $recipe)
                        @php
                            $item = $recipe->ingredient;
                            [$harga, $dasar] = $item ? $item->hargaPerSatuan() : [0, ''];
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $item ? $item->{$b::NAMA} : 'Bahan tidak ditemukan' }}</strong>
                                @if ($adaCatatan && $recipe->{$r::CATATAN})
                                    <small class="mm-catatan">{{ $recipe->{$r::CATATAN} }}</small>
                                @endif
                            </td>
                            <td>
                                @if ($item)
                                    Rp{{ $angka($item->{$b::HARGA}) }} / {{ $angka($item->{$b::ISI}) }} {{ $item->{$b::SATUAN} }}
                                    <small class="mm-catatan">Rp{{ $angka($harga) }} / {{ $dasar }}</small>
                                @endif
                            </td>
                            <td>{{ $angka($recipe->{$r::TAKARAN}) }} {{ $dasar }}</td>
                            <td><strong>Rp{{ $angka($recipe->subtotal()) }}</strong></td>
                            <td>
                                <div class="mm-actions">
                                    <a href="{{ route('recipes.edit', $recipe) }}" class="mm-btn-sm">Ubah Takaran</a>
                                    <form method="POST" action="{{ route('recipes.destroy', $recipe) }}"
                                          onsubmit="return confirm('Lepas bahan ini dari resep?')">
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
                    <tr><td colspan="3">Total biaya bahan per 1 produk</td><td colspan="2">Rp{{ $angka($totalPerUnit) }}</td></tr>
                </tfoot>
            </table>
        </section>
    @endif

    <script>
        // Menampilkan satuan sesuai bahan yang dipilih
        const bahan = document.getElementById('bahan');
        if (bahan) {
            const tampilkanSatuan = () => {
                const satuan = bahan.options[bahan.selectedIndex].dataset.satuan;
                document.getElementById('satuan').textContent = satuan ? '(' + satuan + ')' : '';
            };
            bahan.addEventListener('change', tampilkanSatuan);
            tampilkanSatuan();
        }
    </script>
</x-app-layout>
