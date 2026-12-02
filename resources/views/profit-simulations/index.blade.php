<x-app-layout>
<h1 class="ps-h1">Profit Simulations</h1>
<p class="ps-sub">Uji proyeksi omzet, biaya, laba bersih, dan margin sebelum menjalankan strategi jualan.</p>
<hr class="ps-hr">

@if (session('status'))
    <div class="ps-flash" role="status">{{ session('status') }}</div>
@endif

@if ($products->isEmpty())
    <div class="ps-panel ps-empty">
        <strong>Belum ada produk</strong>
        <p>Tambahkan produk dulu supaya bisa membuat simulasi.</p>
        <a class="ps-btn" href="{{ route('products.create') }}">+ Tambahkan Produk Anda</a>
    </div>
@else
<div x-data="profitSim(@js([
        'qty' => (int) old('simulated_sales_qty', 50),
        'price' => (float) old('selling_price_per_unit', $defaults['price']),
        'hpp' => (float) old('hpp_per_unit', $defaults['hpp']),
        'fee' => (float) old('channel_fee_per_unit', 0),
        'extra' => (float) old('extra_cost', 0),
        'defaults' => $defaults,
    ]))">

    <form method="GET" action="{{ route('simulations.index') }}" class="ps-top">
        <div>
            <label for="product">Produk</label>
            <select id="product" name="product" onchange="this.form.submit()">
                @foreach ($products as $p)
                    <option value="{{ $p->id_products }}" @selected($p->id_products === $product->id_products)>{{ $p->name_products }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="threshold">Ambang margin tipis (%)</label>
            <input id="threshold" type="number" min="0" step="1" x-model.number="threshold">
        </div>
    </form>

    <div class="ps-grid">
        {{-- Panel konfigurasi + form simpan --}}
        <form method="POST" action="{{ route('simulations.store') }}" class="ps-panel">
            @csrf
            <input type="hidden" name="id_products" value="{{ $product->id_products }}">
            <input type="hidden" name="id_pricing" value="{{ $pricing->id_pricing ?? '' }}">
            <h2>Konfigurasi skenario</h2>

            <div class="ps-fields">
                <div class="full">
                    <label for="scenario_name">Nama skenario</label>
                    <input id="scenario_name" name="scenario_name" maxlength="100" value="{{ old('scenario_name') }}" placeholder="Contoh: Promo aplikasi 25%">
                </div>
                <div>
                    <label for="qty">Target qty terjual <small>(min. 1)</small></label>
                    <input id="qty" name="simulated_sales_qty" type="number" min="1" step="1" x-model.number="qty" required>
                    @error('simulated_sales_qty')<div class="ps-err">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="price">Harga jual per unit</label>
                    <div class="pre"><span>Rp</span><input id="price" name="selling_price_per_unit" type="number" min="0" step="any" x-model.number="price" required></div>
                    @error('selling_price_per_unit')<div class="ps-err">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="hpp">HPP per unit</label>
                    <div class="pre"><span>Rp</span><input id="hpp" name="hpp_per_unit" type="number" min="0" step="any" x-model.number="hpp" required></div>
                    @error('hpp_per_unit')<div class="ps-err">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="fee">Potongan channel per unit</label>
                    <div class="pre"><span>Rp</span><input id="fee" name="channel_fee_per_unit" type="number" min="0" step="any" x-model.number="fee"></div>
                    @error('channel_fee_per_unit')<div class="ps-err">{{ $message }}</div>@enderror
                </div>
                <div class="full">
                    <label for="extra">Biaya extra <small>(iklan, ongkir, sewa lapak/event)</small></label>
                    <div class="pre"><span>Rp</span><input id="extra" name="extra_cost" type="number" min="0" step="any" x-model.number="extra"></div>
                    @error('extra_cost')<div class="ps-err">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="ps-alert" x-show="price < hpp" x-cloak>
                Harga jual simulasi di bawah HPP per unit. Tiap unit terjual pasti rugi.
            </div>
            <div class="ps-err" x-show="!valid" x-cloak>Qty minimal 1 dan semua nilai biaya tidak boleh negatif.</div>

            <div class="ps-actions">
                <button type="button" class="ps-btn ghost" @click="reset()">Reset ke HPP &amp; harga aktif</button>
                <button type="submit" class="ps-btn" :disabled="!valid">+ Simpan Skenario</button>
            </div>
        </form>

        {{-- Kartu proyeksi real-time (hanya tampilan; angka final dihitung ulang di server saat simpan) --}}
        <div class="ps-panel ps-sticky" aria-live="polite">
            <h2>Proyeksi</h2>
            <div class="ps-status" :class="status.cls">
                <span x-text="status.label"></span>
                <b x-text="pct(margin)"></b>
            </div>
            <dl>
                <div class="ps-line"><dt>Omzet</dt><dd x-text="rp(revenue)"></dd></div>
                <div class="ps-line"><dt>Total HPP</dt><dd x-text="rp(totalHpp)"></dd></div>
                <div class="ps-line"><dt>Total biaya channel</dt><dd x-text="rp(totalFee)"></dd></div>
                <div class="ps-line"><dt>Biaya extra</dt><dd x-text="rp(extra)"></dd></div>
                <div class="ps-line total"><dt>Laba bersih</dt><dd x-text="rp(profit)"></dd></div>
            </dl>
        </div>
    </div>
</div>

{{-- Riwayat & perbandingan --}}
@php $best = $simulations->max('projected_profit'); @endphp
<div class="ps-panel ps-hist">
    <h2>Riwayat &amp; perbandingan skenario</h2>
    <div class="ps-tw">
        <table>
            <thead>
                <tr><th>Skenario</th><th>Qty</th><th>Harga jual</th><th>Omzet</th><th>Total HPP</th><th>Channel + extra</th><th>Laba bersih</th><th>Margin</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($simulations as $s)
                @php $neg = $s->projected_profit < 0; @endphp
                <tr>
                    <td>{{ $s->scenario_name }} @if ($simulations->count() > 1 && $s->projected_profit == $best)<small class="pos">(terbaik)</small>@endif</td>
                    <td>{{ number_format($s->simulated_sales_qty, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($s->selling_price_per_unit, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($s->revenue, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($s->total_hpp, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($s->total_channel_fee + $s->extra_cost, 0, ',', '.') }}</td>
                    <td class="{{ $neg ? 'neg' : 'pos' }}">{{ $neg ? '−' : '' }}Rp {{ number_format(abs($s->projected_profit), 0, ',', '.') }}</td>
                    <td class="{{ $neg ? 'neg' : 'pos' }}">{{ number_format($s->net_margin_percent, 1, ',', '.') }}%</td>
                    <td>
                        <form method="POST" action="{{ route('simulations.destroy', $s) }}" onsubmit="return confirm('Hapus skenario ini?')">
                            @csrf @method('DELETE')
                            <button class="ps-del" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="ps-none"><strong>Belum ada skenario</strong><br>Isi form di atas, lalu simpan untuk membandingkan strategi jualan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

<style>
[x-cloak]{display:none!important}
.ps-h1{font-size:24px;font-weight:700;margin:0}.ps-sub{max-width:520px;margin:4px 0 16px}.ps-hr{border:0;border-top:2px solid #cfcfcf;margin:0 0 28px}
.ps-flash{background:#d8f1e2;color:#0b7a43;padding:10px 14px;border-radius:10px;margin-bottom:16px;font-weight:600}
.ps-prod{padding:10px 0}.ps-prod a{color:#b35f00}
.ps-top{display:flex;gap:16px;flex-wrap:wrap;margin-bottom:20px}.ps-top>div{flex:1;min-width:200px;max-width:340px}
.ps-grid{display:grid;gap:20px;grid-template-columns:1fr}
@media(min-width:1000px){.ps-grid{grid-template-columns:1.15fr .85fr;align-items:start}.ps-sticky{position:sticky;top:20px}}
.ps-panel{background:#ededed;border-radius:24px;padding:28px}.ps-panel h2{font-size:18px;font-weight:700;margin:0 0 16px}
.ps-fields{display:grid;gap:14px;grid-template-columns:1fr 1fr}.ps-fields .full{grid-column:1/-1}
.ps-panel label,.ps-top label{display:block;font-weight:600;margin-bottom:5px}label small{font-weight:400;color:#555}
.ps-panel input,.ps-panel select,.ps-top input,.ps-top select{width:100%;font:inherit;background:#fff;border:1px solid #cfcfcf;border-radius:10px;padding:10px 12px}
.pre{position:relative}.pre span{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#555}.pre input{padding-left:38px}
.ps-err{color:#b3261e;font-size:12px;margin-top:3px}.ps-alert{margin-top:12px;padding:10px 14px;border-radius:10px;background:#fbdcd8;color:#b3261e;font-weight:500}
.ps-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:18px}
.ps-btn{font:700 14px inherit;border:0;border-radius:14px;padding:12px 22px;cursor:pointer;background:#ff9a1f;color:#111;text-decoration:none;display:inline-block}
.ps-btn.ghost{background:#fff;border:1px solid #cfcfcf;font-weight:600}.ps-btn:disabled{opacity:.5;cursor:not-allowed}
.ps-status{display:flex;justify-content:space-between;align-items:center;padding:14px 16px;border-radius:14px;margin-bottom:14px;font-weight:600}.ps-status b{font-size:24px}
.ps-status.ok{background:#d8f1e2;color:#0b7a43}.ps-status.thin{background:#ffe8bd;color:#8a5400}.ps-status.bad{background:#fbdcd8;color:#b3261e}
.ps-panel dl{margin:0}.ps-line{display:flex;justify-content:space-between;gap:12px;padding:9px 0;border-bottom:1px solid #cfcfcf}
.ps-line dt{color:#555}.ps-line dd{margin:0;font-weight:600}.ps-line.total{border:0;font-size:16px}.ps-line.total dt{color:#111;font-weight:700}
.ps-hist{margin-top:20px}.ps-tw{overflow-x:auto;background:#fff;border-radius:14px}
.ps-tw table{width:100%;border-collapse:collapse;min-width:780px}.ps-tw th,.ps-tw td{padding:11px 12px;text-align:right;border-bottom:1px solid #e3e3e3;white-space:nowrap}
.ps-tw th:first-child,.ps-tw td:first-child{text-align:left}.ps-tw th:last-child,.ps-tw td:last-child{text-align:center}.ps-tw th{font-size:12px;color:#555}
.neg{color:#b3261e}.pos{color:#0b7a43}.ps-del{background:none;border:1px solid #cfcfcf;color:#b3261e;border-radius:8px;padding:4px 10px;cursor:pointer}
.ps-none{text-align:center!important;padding:32px!important;color:#555}.ps-empty{text-align:center}
@media(max-width:640px){.ps-fields{grid-template-columns:1fr}.ps-panel{padding:20px}}
</style>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('profitSim', (init) => ({
        ...init,
        threshold: 15,
        get valid() {
            return Number.isInteger(this.qty) && this.qty >= 1 &&
                [this.price, this.hpp, this.fee, this.extra].every(v => Number.isFinite(v) && v >= 0);
        },
        get revenue() { return (this.price || 0) * (this.qty || 0); },
        get totalHpp() { return (this.hpp || 0) * (this.qty || 0); },
        get totalFee() { return (this.fee || 0) * (this.qty || 0); },
        get profit() { return this.revenue - (this.totalHpp + this.totalFee + (this.extra || 0)); },
        get margin() { return this.revenue === 0 ? 0 : this.profit / this.revenue * 100; },
        get status() {
            if (this.profit < 0) return { cls: 'bad', label: 'Rugi' };
            if (this.margin < this.threshold) return { cls: 'thin', label: 'Margin tipis' };
            return { cls: 'ok', label: 'Aman, untung' };
        },
        rp(n) { return (n < 0 ? '−' : '') + 'Rp ' + Math.abs(Math.round(n)).toLocaleString('id-ID'); },
        pct(n) { return (Math.round(n * 10) / 10).toLocaleString('id-ID') + '%'; },
        reset() { this.qty = 50; this.hpp = this.defaults.hpp; this.price = this.defaults.price; this.fee = 0; this.extra = 0; },
    }));
});
</script>
</x-app-layout>