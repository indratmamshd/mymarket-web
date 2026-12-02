@php
    $rp = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');
    $hpp = round($modal['hpp_per_unit'], 2);
    // Pricing dianggap usang kalau resep/biaya/target berubah setelah disimpan
    $usang = $pricing && abs($pricing->hpp_per_unit - $hpp) > 0.01;
    $hargaAwal = old('selling_price', $pricing?->recommended_price);
@endphp
<x-app-layout>
<style>
    .pr-isi { min-width: 0; color: #14100c; }
    .pr-isi * { box-sizing: border-box; }
    .pr-kepala { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; border-bottom: 2px solid #ccc; padding-bottom: 12px; }
    .pr-kepala h1 { margin: 0 0 4px; font-size: 24px; }
    .pr-kepala p { margin: 0; font-size: 14px; }
    .pr-nav { display: flex; gap: 10px; flex-wrap: wrap; margin: 16px 0; }
    .pr-nav a { border: 1px solid #d6d3d1; border-radius: 8px; padding: 9px 16px; color: inherit; text-decoration: none; font-size: 13px; font-weight: bold; }
    .pr-kartu { border: 1px solid #e2e0de; border-radius: 10px; padding: 20px; margin-bottom: 16px; }
    .pr-kartu h2 { margin: 0 0 14px; font-size: 16px; font-weight: 500; }
    .pr-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 12px; }
    .pr-kotak { border: 1px solid #e2e0de; border-radius: 10px; padding: 14px 16px; }
    .pr-kotak.utama { background: #fff0db; }
    .pr-kotak span, .pr-kotak small { display: block; color: #6b6560; font-size: 12px; }
    .pr-kotak b { display: block; font-size: 24px; margin: 4px 0; }
    .pr-isi label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 6px; }
    .pr-isi input, .pr-isi select { width: 100%; padding: 10px 12px; border: 1px solid #d6d3d1; border-radius: 8px; font: inherit; background: #fff; }
    .pr-isi button { padding: 11px 22px; border: 0; border-radius: 8px; background: #ff9720; font: inherit; font-weight: bold; cursor: pointer; }
    .pr-isi button:disabled { background: #e5e3e1; color: #8a847e; cursor: not-allowed; }
    .pr-badge { display: inline-block; padding: 5px 14px; border-radius: 99px; font-size: 13px; font-weight: bold; }
    .hijau { background: #e3f4e5; color: #1e6b2a; }
    .kuning { background: #fff3c4; color: #7a5800; }
    .merah { background: #fde4e1; color: #a52a1d; }
    .pr-info { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
    .pr-ket { color: #6b6560; font-size: 12px; margin: 10px 0 0; }
    .pr-isi table { width: 100%; border-collapse: collapse; margin-top: 14px; font-size: 14px; }
    .pr-isi th, .pr-isi td { text-align: left; padding: 10px; border-bottom: 1px solid #eee; }
    .pr-isi th { background: #fff0db; }
</style>

<main class="pr-isi">
    <div class="pr-kepala">
        <div>
            <h1>Pricing: {{ $product->name_products }}</h1>
            <p>Penentuan harga untuk 1 batch ({{ $modal['qty_batch'] }} produk).</p>
        </div>
        <div>
            <select aria-label="Pilih produk" onchange="location.href = this.value">
                @foreach ($daftar as $item)
                    <option value="{{ route('products.pricing.show', $item) }}"
                        @selected($item->id_products == $product->id_products)>{{ $item->name_products }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="pr-nav">
        <a href="{{ route('products.recipes.index', $product) }}">Resep Produk</a>
        <a href="{{ route('products.expenses.index', $product) }}">Biaya</a>
        @if ($pricing && ! $usang)
            <a href="{{ route('products.simulations.index', $product) }}">Simulasi →</a>
        @endif
    </div>

    @if (session('success'))
        <div class="pr-info hijau">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="pr-info merah">{{ $errors->first() }}</div>
    @endif
    @if ($usang)
        <div class="pr-info kuning">HPP sudah berubah sejak harga terakhir disimpan. Simpan ulang sebelum simulasi.</div>
    @endif
    @if ($hpp <= 0)
        <div class="pr-info merah">HPP masih Rp0. Lengkapi resep, biaya, dan target produksi dulu.</div>
    @endif

    {{-- 1. Ringkasan modal --}}
    <section class="pr-kartu">
        <h2>1. Modal per Unit</h2>
        <div class="pr-grid">
            <div class="pr-kotak">
                <span>Bahan Baku per Unit</span>
                <b>{{ $rp($modal['bahan_per_unit']) }}</b>
                <small>{{ $rp($modal['total_bahan']) }} ÷ {{ $modal['qty_batch'] }} produk</small>
            </div>
            <div class="pr-kotak">
                <span>Operasional per Unit</span>
                <b>{{ $rp($modal['operasional_per_unit']) }}</b>
                <small>{{ $rp($modal['total_operasional']) }} ÷ {{ $modal['qty_batch'] }} produk</small>
            </div>
            <div class="pr-kotak utama">
                <span>Total HPP per Unit</span>
                <b>{{ $rp($hpp) }}</b>
                <small>batas harga terendah</small>
            </div>
        </div>
    </section>

    <form method="POST" action="{{ route('products.pricing.store', $product) }}">
        @csrf

        {{-- 2. Dua mode harga --}}
        <section class="pr-kartu">
            <h2>2. Tentukan Harga Jual</h2>
            <div class="pr-grid">
                <div>
                    <label for="margin">Target Margin (% dari HPP)</label>
                    <input type="number" id="margin" step="any" min="0" placeholder="30">
                </div>
                <div>
                    <label for="harga">Harga Jual (Rp)</label>
                    <input type="number" id="harga" name="selling_price" step="any" min="1" required value="{{ $hargaAwal }}">
                </div>
                <div>
                    <label for="bulat">Pembulatan Harga</label>
                    <select id="bulat">
                        <option value="0">Tanpa pembulatan</option>
                        <option value="500">Kelipatan Rp500</option>
                        <option value="1000">Kelipatan Rp1.000</option>
                    </select>
                </div>
            </div>
            <p class="pr-ket">Isi salah satu, yang lain terhitung otomatis. Pembulatan berlaku pada harga hasil margin dan harga online.</p>
        </section>

        {{-- 3. Kanal penjualan --}}
        <section class="pr-kartu">
            <h2>3. Kanal Online (opsional)</h2>
            <div class="pr-grid">
                <div>
                    <label for="komisi">Komisi Platform / Biaya Admin (%)</label>
                    <input type="number" id="komisi" step="any" min="0" max="99" value="0">
                </div>
            </div>
            <table>
                <thead><tr><th>Kanal</th><th>Harga Jual</th><th>Potongan</th><th>Profit Bersih</th></tr></thead>
                <tbody>
                    <tr><td>Offline</td><td id="offHarga">-</td><td>Rp0</td><td id="offProfit">-</td></tr>
                    <tr><td>Online</td><td id="onHarga">-</td><td id="onPotong">-</td><td id="onProfit">-</td></tr>
                </tbody>
            </table>
            <p class="pr-ket">Simulasi tampilan saja, komisi tidak ikut disimpan ke tabel pricing.</p>
        </section>

        {{-- 4. Status dan simpan --}}
        <section class="pr-kartu">
            <h2>4. Status &amp; Simpan</h2>
            <div class="pr-grid">
                <div class="pr-kotak"><span>Margin Aktual</span><b id="hasilMargin">-</b></div>
                <div class="pr-kotak"><span>Profit per Unit</span><b id="hasilProfit">-</b></div>
                <div class="pr-kotak"><span>Proyeksi Laba per Batch</span><b id="hasilBatch">-</b><small>jika semua terjual offline</small></div>
            </div>
            <p><span id="badge" class="pr-badge" aria-live="polite">Isi harga dulu</span></p>
            <button type="submit" id="simpan">Simpan / Terapkan Harga</button>
            @if ($pricing && ! $usang)
                <span class="pr-badge hijau">Siap Simulasi</span>
            @endif
            <p class="pr-ket">Hijau: margin minimal {{ $marginSehat }}%. Kuning: di bawah {{ $marginSehat }}%. Merah: di bawah HPP.</p>
        </section>
    </form>
</main>

<script>
    const HPP = @json($hpp);
    const QTY = @json($modal['qty_batch']);
    const SEHAT = @json($marginSehat);

    const el = (id) => document.getElementById(id);
    const rupiah = (n) => (n < 0 ? '-' : '') + 'Rp' + Math.abs(Math.round(n)).toLocaleString('id-ID');
    const dua = (n) => Math.round(n * 100) / 100;
    let mode = 'harga'; // input yang terakhir diubah

    function bulatkan(nilai, fungsi = Math.round) {
        const kelipatan = Number(el('bulat').value);
        return kelipatan ? fungsi(dua(nilai) / kelipatan) * kelipatan : dua(nilai);
    }

    function hargaDariMargin() {
        if (el('margin').value === '' || HPP <= 0) { el('harga').value = ''; return; }
        const asli = HPP * (1 + Number(el('margin').value) / 100);
        let harga = bulatkan(asli);
        if (harga < HPP) harga = bulatkan(asli, Math.ceil); // jangan sampai rugi karena pembulatan
        el('harga').value = harga;
    }

    function marginDariHarga() {
        const harga = Number(el('harga').value);
        el('margin').value = harga > 0 && HPP > 0 ? dua((harga - HPP) / HPP * 100) : '';
    }

    function tampilkan() {
        const harga = Number(el('harga').value);
        const komisi = Math.min(Math.max(Number(el('komisi').value), 0), 99) / 100;
        const ada = harga > 0 && HPP > 0;
        const profit = harga - HPP;
        const margin = ada ? profit / HPP * 100 : 0;
        // Harga online dibulatkan ke atas supaya pemasukan bersih tidak berkurang
        const online = bulatkan(harga / (1 - komisi), Math.ceil);
        const potongan = online * komisi;

        el('hasilMargin').textContent = ada ? dua(margin).toLocaleString('id-ID') + '%' : '-';
        el('hasilProfit').textContent = ada ? rupiah(profit) : '-';
        el('hasilBatch').textContent = ada ? rupiah(profit * QTY) : '-';
        el('offHarga').textContent = ada ? rupiah(harga) : '-';
        el('offProfit').textContent = ada ? rupiah(profit) : '-';
        el('onHarga').textContent = ada ? rupiah(online) : '-';
        el('onPotong').textContent = ada ? rupiah(potongan) : '-';
        el('onProfit').textContent = ada ? rupiah(online - potongan - HPP) : '-';

        let kelas = '', teks = 'Isi harga dulu';
        if (ada) {
            if (dua(harga) < HPP) { kelas = 'merah'; teks = 'Rugi / di bawah HPP'; }
            else if (dua(margin) < SEHAT) { kelas = 'kuning'; teks = 'Margin tipis'; }
            else { kelas = 'hijau'; teks = 'Margin aman'; }
        }
        el('badge').className = 'pr-badge ' + kelas;
        el('badge').textContent = teks;
        el('simpan').disabled = !ada || dua(harga) < HPP;
    }

    el('margin').addEventListener('input', () => { mode = 'margin'; hargaDariMargin(); tampilkan(); });
    el('harga').addEventListener('input', () => { mode = 'harga'; marginDariHarga(); tampilkan(); });
    el('komisi').addEventListener('input', tampilkan);
    el('bulat').addEventListener('change', () => {
        if (mode === 'margin') hargaDariMargin();
        tampilkan();
    });

    // Nilai awal: harga tersimpan, atau margin sehat kalau belum ada
    if (el('harga').value) { marginDariHarga(); }
    else if (HPP > 0) { mode = 'margin'; el('margin').value = SEHAT; hargaDariMargin(); }
    tampilkan();
</script>
</x-app-layout>