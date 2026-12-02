<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/recipes.css') }}">
    <link rel="stylesheet" href="{{ asset('css/expenses.css') }}">
    @php
        $x = \App\Models\Expense::class;
        $terpilih = old($x::TIPE, $expense->{$x::TIPE});
    @endphp

    <div class="mm-page-head">
        <div>
            <h1 class="besar">Ubah Biaya</h1>
            <p>Produk: {{ $product->name_products }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('expenses.update', $expense) }}" class="mm-form">
        @csrf
        @method('PUT')

        <div class="mm-field">
            <label for="tipe">Tipe</label>
            <select id="tipe" name="{{ $x::TIPE }}" required>
                @foreach ($x::DAFTAR_TIPE as $nilai => $label)
                    <option value="{{ $nilai }}" {{ $terpilih === $nilai ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            @error($x::TIPE) <span class="mm-error">{{ $message }}</span> @enderror
        </div>

        <div class="mm-field">
            <label for="nama">Nama Biaya</label>
            <input type="text" id="nama" name="{{ $x::NAMA }}" maxlength="150" required
                   value="{{ old($x::NAMA, $expense->{$x::NAMA}) }}">
            @error($x::NAMA) <span class="mm-error">{{ $message }}</span> @enderror
        </div>

        <div class="mm-field">
            <label for="biaya">Biaya per Batch (Rp)</label>
            <small>( Tulis angka saja, contoh: 100000 )</small>
            <input type="number" id="biaya" name="{{ $x::BIAYA }}" min="0" step="any" required
                   value="{{ old($x::BIAYA, $expense->{$x::BIAYA}) }}">
            @error($x::BIAYA) <span class="mm-error">{{ $message }}</span> @enderror
        </div>

        <div class="mm-form-actions">
            <a href="{{ route('products.expenses.index', $product) }}" class="mm-btn mm-btn-white">Batal</a>
            <button type="submit" class="mm-btn mm-btn-orange">Simpan Biaya</button>
        </div>
    </form>
</x-app-layout>
