<x-app-layout>
    <div class="mm-page-head">
        <h1 class="besar">Ubah Produk</h1>
    </div>

    <form method="POST" action="{{ route('products.update', $product) }}" class="mm-form">
        @method('PUT')
        @include('products._form')
    </form>
</x-app-layout>
