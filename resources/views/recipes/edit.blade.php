<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/recipes.css') }}">
    @php
        $r = \App\Models\ProductRecipe::class;
        $b = \App\Models\Ingredient::class;
        $item = $recipe->ingredient;
        $dasar = $item ? $item->hargaPerSatuan()[1] : '';
    @endphp

    <div class="mm-page-head">
        <div>
            <h1 class="besar">Ubah Takaran</h1>
            <p>{{ $item ? $item->{$b::NAMA} : 'Bahan' }} pada resep {{ $product->name_products }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('recipes.update', $recipe) }}" class="mm-form">
        @csrf
        @method('PUT')

        <div class="mm-field">
            <label for="takaran">Takaran ({{ $dasar }})</label>
            <small>( Untuk membuat 1 produk )</small>
            <input type="number" id="takaran" name="{{ $r::TAKARAN }}" min="0" step="any" required
                   value="{{ old($r::TAKARAN, $recipe->{$r::TAKARAN}) }}">
            @error($r::TAKARAN) <span class="mm-error">{{ $message }}</span> @enderror
        </div>

        @if ($adaCatatan)
            <div class="mm-field">
                <label for="catatan">Catatan (opsional)</label>
                <input type="text" id="catatan" name="{{ $r::CATATAN }}" maxlength="255"
                       value="{{ old($r::CATATAN, $recipe->{$r::CATATAN}) }}">
                @error($r::CATATAN) <span class="mm-error">{{ $message }}</span> @enderror
            </div>
        @endif

        <div class="mm-form-actions">
            <a href="{{ route('products.recipes.index', $product) }}" class="mm-btn mm-btn-white">Batal</a>
            <button type="submit" class="mm-btn mm-btn-orange">Simpan Takaran</button>
        </div>
    </form>
</x-app-layout>
