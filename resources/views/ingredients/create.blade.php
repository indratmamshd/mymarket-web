<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/ingredients.css') }}">

    <div class="mm-page-head">
        <h1 class="besar">Tambah Bahan Baku</h1>
    </div>

    <form method="POST" action="{{ route('ingredients.store') }}" class="mm-form">
        @include('ingredients._form')
    </form>
</x-app-layout>
