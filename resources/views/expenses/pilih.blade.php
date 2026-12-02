<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/recipes.css') }}">
    <link rel="stylesheet" href="{{ asset('css/expenses.css') }}">
    @php
        $x = \App\Models\Expense::class;
    @endphp

    <div class="mm-page-head">
        <div>
            <h1>Expenses</h1>
            <p>Pilih produk untuk mengatur biaya tenaga kerja dan operasionalnya.</p>
        </div>
    </div>

    @if ($products->isEmpty())
        <section class="mm-blank">
            <h2>Belum ada produk</h2>
            <p>Tambahkan produk terlebih dahulu, lalu catat biayanya.</p>
            <a href="{{ route('products.create') }}" class="mm-btn mm-btn-orange mm-btn-big">+ Tambahkan Produk Anda</a>
        </section>
    @else
        <div class="mm-pilihan">
            @foreach ($products as $product)
                @php
                    $baris = $biaya->get($product->getKey(), collect());
                    $total = $baris->sum(fn ($e) => (float) $e->{$x::BIAYA});
                @endphp
                <a href="{{ route('products.expenses.index', $product) }}" class="mm-card mm-produk">
                    <h2>{{ $product->name_products }}</h2>
                    <p class="mm-muted">{{ $baris->count() }} komponen biaya</p>
                    <strong>Rp{{ number_format($total, 0, ',', '.') }}</strong>
                    <small class="mm-muted">biaya per batch, di luar bahan</small>
                    <span class="mm-link">{{ $baris->isEmpty() ? 'Catat biaya →' : 'Atur biaya →' }}</span>
                </a>
            @endforeach
        </div>
    @endif
</x-app-layout>
