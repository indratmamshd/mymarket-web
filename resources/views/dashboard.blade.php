<x-app-layout>
    <div class="mm-top">
        <div>
            <h1 class="mm-title-script">Dashboard</h1>
            <p class="mm-muted">Selamat {{ $waktu }}, {{ Auth::user()->name }}</p>
        </div>
        <div class="mm-top-actions">
            <a href="{{ route('products.index') }}" class="mm-btn mm-btn-white">Semua produk</a>
            <a href="{{ route('products.create') }}" class="mm-btn mm-btn-black">+ Catat Produk</a>
        </div>
    </div>

    {{-- Ringkasan angka --}}
    <section class="mm-card mm-stats">
        <div>
            <span>Total produk</span>
            <strong>{{ $totalProduk }}</strong>
            <small>dari total {{ $totalProduk }} produk tersimpan</small>
        </div>
        <div>
            <span>Produk dan jumlah bahan baku yang tersimpan</span>
            <strong>{{ $totalBahan }}</strong>
            <small>sudah bergabung</small>
        </div>
        <div>
            <span class="tebal">Rata-rata Margin Keuntungan</span>
            <strong>{{ $rataMargin }}%</strong>
            <small>dari produk yang terhitung</small>
        </div>
        <div>
            <span class="tebal">Estimasi Keuntungan</span>
            <strong>Rp{{ number_format($estimasiUntung, 0, ',', '.') }}</strong>
            <small class="tebal">dari simulasi terjual</small>
        </div>
    </section>

    <div class="mm-grid">
        {{-- Produk terbaru --}}
        <section class="mm-card">
            <div class="mm-card-head">
                <div>
                    <h2 class="mm-script">Produk Terbaru</h2>
                    <p class="mm-muted mm-small">
                        {{ $produkTerbaru->isEmpty() ? 'Belum ada produk terdaftar.' : 'Berikut produk yang terakhir ditambahkan.' }}
                    </p>
                </div>
                <a href="{{ route('products.index') }}" class="mm-link">Semua Produk →</a>
            </div>

            <div class="mm-card-body">
                @if ($produkTerbaru->isEmpty())
                    <div class="mm-empty">
                        <p>Tidak ada produk yang terdaftar</p>
                        <a href="{{ route('products.create') }}" class="mm-btn mm-btn-orange">Masukkan Produk pertama Anda</a>
                    </div>
                @else
                    <ul class="mm-list">
                        @foreach ($produkTerbaru as $produk)
                            <li>
                                <strong>{{ $produk->name_products }}</strong>
                                <span class="mm-muted">Target {{ number_format($produk->target_batch_qty, 0, ',', '.') }} per produksi</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>

        {{-- Tahap kesiapan --}}
        <section class="mm-card mm-ready">
            <h2 class="mm-script">Tahap Kesiapan Produk</h2>
            @php $totalTahap = array_sum(array_column($tahap, 'jumlah')); @endphp
            <div class="mm-progress">
                @foreach ($tahap as $t)
                    @if ($t['jumlah'] > 0)
                        <i style="width: {{ $t['jumlah'] / $totalTahap * 100 }}%; background: {{ $t['warna'] }}"></i>
                    @endif
                @endforeach
            </div>
            <ul>
                @foreach ($tahap as $t)
                    <li>
                        <span><i style="background: {{ $t['warna'] }}"></i>{{ $t['nama'] }}</span>
                        <span>{{ $t['jumlah'] }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
</x-app-layout>
