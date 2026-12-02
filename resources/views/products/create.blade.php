<x-app-layout>
    <div class="mm-page-head">
        <h1 class="besar">Tambahkan Produk Anda</h1>
    </div>

    <form method="POST" action="{{ route('products.store') }}" class="mm-form">
        @include('products._form')
    </form>
</x-app-layout>
