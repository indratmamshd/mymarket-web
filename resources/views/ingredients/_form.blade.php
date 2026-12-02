@php
    $m = \App\Models\Ingredient::class;
@endphp
@csrf

<div class="mm-field">
    <label for="nama">Nama Bahan</label>
    <input type="text" id="nama" name="{{ $m::NAMA }}" maxlength="150" required placeholder="Contoh: Tepung Terigu"
           value="{{ old($m::NAMA, isset($ingredient) ? $ingredient->{$m::NAMA} : '') }}">
    @error($m::NAMA) <span class="mm-error">{{ $message }}</span> @enderror
</div>

<div class="mm-field">
    <label for="harga">Harga Beli Kemasan (Rp)</label>
    <small>( Tulis angka saja, contoh: 28000 )</small>
    <input type="number" id="harga" name="{{ $m::HARGA }}" min="0" step="any" required
           value="{{ old($m::HARGA, isset($ingredient) ? $ingredient->{$m::HARGA} : '') }}">
    @error($m::HARGA) <span class="mm-error">{{ $message }}</span> @enderror
</div>

<div class="mm-field">
    <label for="isi">Isi Kemasan</label>
    <small>( Contoh: 500 untuk kemasan 500 gram )</small>
    <input type="number" id="isi" name="{{ $m::ISI }}" min="0" step="any" required
           value="{{ old($m::ISI, isset($ingredient) ? $ingredient->{$m::ISI} : '') }}">
    @error($m::ISI) <span class="mm-error">{{ $message }}</span> @enderror
</div>

<div class="mm-field">
    <label for="satuan">Satuan</label>
    @php
        $terpilih = old($m::SATUAN, isset($ingredient) ? $ingredient->{$m::SATUAN} : 'gram');
    @endphp
    <select id="satuan" name="{{ $m::SATUAN }}" required>
        @foreach (array_keys($m::DAFTAR_SATUAN) as $satuan)
            <option value="{{ $satuan }}" {{ $terpilih === $satuan ? 'selected' : '' }}>{{ $satuan }}</option>
        @endforeach
    </select>
    @error($m::SATUAN) <span class="mm-error">{{ $message }}</span> @enderror
</div>

<div class="mm-form-actions">
    <a href="{{ route('ingredients.index') }}" class="mm-btn mm-btn-white">Batal</a>
    <button type="submit" class="mm-btn mm-btn-orange">Simpan Bahan</button>
</div>
