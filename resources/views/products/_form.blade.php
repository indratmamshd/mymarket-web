@csrf

<div class="mm-field">
    <label for="name_products">Nama Produk</label>
    <input type="text" id="name_products" name="name_products" maxlength="150" required
           value="{{ old('name_products', $product->name_products ?? '') }}">
    @error('name_products') <span class="mm-error">{{ $message }}</span> @enderror
</div>

<div class="mm-field">
    <label for="target_batch_qty">Target produk per produksi</label>
    <small>( Ekspektasi produk yang dihasilkan dalam satu produksi )</small>
    <input type="number" id="target_batch_qty" name="target_batch_qty" min="1" step="1" required
           value="{{ old('target_batch_qty', $product->target_batch_qty ?? '') }}">
    @error('target_batch_qty') <span class="mm-error">{{ $message }}</span> @enderror
</div>

<div class="mm-field">
    <label for="description">Penjelasan Produk</label>
    <textarea id="description" name="description" rows="2">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description') <span class="mm-error">{{ $message }}</span> @enderror
</div>

<div class="mm-form-actions">
    <a href="{{ route('products.index') }}" class="mm-btn mm-btn-white">Batal</a>
    <button type="submit" class="mm-btn mm-btn-orange">Simpan Produk</button>
</div>
