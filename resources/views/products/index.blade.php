<x-app-layout>
    <div class="mm-page-head">
        <div>
            <h1>Products</h1>
            <p>Daftar produk yang dikelola, target batch produksi, serta status perhitungan HPP dan simulasi profit Anda.</p>
        </div>
        @if ($products->isNotEmpty())
            <a href="{{ route('products.create') }}" class="mm-btn mm-btn-orange">+ Tambah Produk</a>
        @endif
    </div>

    @if (session('sukses'))
        <p class="mm-alert">{{ session('sukses') }}</p>
    @endif

    @if ($products->isEmpty())
        <section class="mm-blank">
            <div class="mm-plus">+++</div>
            <h2>Belum ada produk</h2>
            <p>Produk terhubung ke takaran bahan baku, biaya produksi, dan perhitungan HPP. Mulai dengan menambahkan produk pertama Anda.</p>
            <a href="{{ route('products.create') }}" class="mm-btn mm-btn-orange mm-btn-big">+ Tambahkan Produk Anda</a>
        </section>
    @else
        <section class="mm-card mm-table-wrap">
            <table class="mm-table">
                <thead>
                    <tr><th>Nama Produk</th><th>Target per produksi</th><th>Penjelasan</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td><strong>{{ $product->name_products }}</strong></td>
                            <td>{{ number_format($product->target_batch_qty, 0, ',', '.') }}</td>
                            <td>{{ $product->description ?: '-' }}</td>
                            <td class="mm-actions">
                                <a href="{{ route('products.edit', $product) }}" class="mm-btn-sm">Edit</a>
                                <form method="POST" action="{{ route('products.destroy', $product) }}"
                                      onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="mm-btn-sm mm-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    @endif
</x-app-layout>
