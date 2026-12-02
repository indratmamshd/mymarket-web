<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/ingredients.css') }}">

    <div class="mm-page-head">
        <h1 class="besar">Ubah Bahan Baku</h1>
    </div>

    <form method="POST" action="{{ route('ingredients.update', $ingredient) }}" class="mm-form">
        @method('PUT')
        @include('ingredients._form')
    </form>
</x-app-layout>
