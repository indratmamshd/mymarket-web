<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/recipes.css') }}">

    <div class="mm-page-head">
        <div>
            <h1>Product Recipes</h1>
            <p>Pilih produk untuk mengatur bahan, takaran, dan biaya bahannya.</p>
        </div>
    </div>

    @if ($products->isEmpty())
        <section class="mm-blank">
            <h2>Belum ada produk</h2>
            <p>Tambahkan produk terlebih dahulu, lalu susun resepnya.</p>
            <a href="{{ route('products.create') }}" class="mm-btn mm-btn-orange mm-btn-big">+ Tambahkan Produk Anda</a>
        </section>
    @else
        <div class="mm-pilihan">
            @foreach ($products as $product)
                @php
                    $baris = $resep->get($product->getKey(), collect());
                    $total = $baris->sum(fn ($r) => $r->subtotal());
                @endphp
                <a href="{{ route('products.recipes.index', $product) }}" class="mm-card mm-produk">
                    <h2>{{ $product->name_products }}</h2>
                    <p class="mm-muted">{{ $baris->count() }} bahan dalam resep</p>
                    <strong>Rp{{ number_format($total, 0, ',', '.') }}</strong>
                    <small class="mm-muted">biaya bahan per 1 produk</small>
                    <span class="mm-link">{{ $baris->isEmpty() ? 'Susun resep →' : 'Atur resep →' }}</span>
                </a>
            @endforeach
        </div>
    @endif
</x-app-layout>
