{{-- Form tambah/ubah produk. Pemilik: Galih Irgy Fachridza --}}
<div class="card-body form">
    <div class="grid-2">
        <div class="field @error('name') has-error @enderror">
            <label class="label" for="name">Nama produk</label>
            <input class="input" id="name" name="name"
                   value="{{ old('name', $product->name) }}"
                   required maxlength="120" placeholder="Contoh: Butter Croissant">
            @error('name')<p class="error">{{ $message }}</p>@enderror
        </div>

        <div class="field @error('category_id') has-error @enderror">
            <label class="label" for="category_id">Kategori</label>
            <select class="select" id="category_id" name="category_id" required>
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')<p class="error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="field @error('description') has-error @enderror">
        <label class="label" for="description">Deskripsi <span class="opt">(opsional)</span></label>
        <textarea class="textarea" id="description" name="description" maxlength="1000"
                  placeholder="Ceritakan rasa dan tampilan produk">{{ old('description', $product->description) }}</textarea>
        @error('description')<p class="error">{{ $message }}</p>@enderror
    </div>

    <div class="grid-2">
        <div class="field @error('price') has-error @enderror">
            <label class="label" for="price">Harga</label>
            <div class="input-group">
                <span class="addon">Rp</span>
                <input class="input" type="number" id="price" name="price"
                       value="{{ old('price', $product->price) }}"
                       min="1000" step="500" required inputmode="numeric" placeholder="22000">
            </div>
            @error('price')
                <p class="error">{{ $message }}</p>
            @else
                <p class="help">Untuk desain custom cake, harga ini hanya sebagai harga tampilan.</p>
            @enderror
        </div>

        <div class="field @error('stock') has-error @enderror">
            <label class="label" for="stock">Stok di outlet</label>
            <input class="input" type="number" id="stock" name="stock"
                   value="{{ old('stock', $product->stock ?? 0) }}"
                   min="0" max="9999" required inputmode="numeric">
            @error('stock')
                <p class="error">{{ $message }}</p>
            @else
                <p class="help">Stok berkurang otomatis saat terjual di Kasir POS.</p>
            @enderror
        </div>
    </div>

    <div class="field @error('image') has-error @enderror">
        <label class="label" for="image">Foto produk <span class="opt">(JPG, PNG, atau WEBP, maks. 2 MB)</span></label>
        <div class="image-field">
            <img id="image-preview" src="{{ $product->imageUrl() }}" alt="Pratinjau foto"
                 class="file-preview {{ $product->imageUrl() ? '' : 'hidden' }}">
            <input class="input" type="file" id="image" name="image"
                   accept="image/jpeg,image/png,image/webp"
                   data-preview="image-preview" style="max-width:360px">
        </div>
        @if ($product->image)
            <label class="check mt-2">
                <input type="checkbox" name="remove_image" value="1"> Hapus foto saat ini
            </label>
        @endif
        @error('image')<p class="error">{{ $message }}</p>@enderror
    </div>

    <div class="grid-2">
        <div class="field">
            <input type="hidden" name="is_custom_design" value="0">
            <label class="check">
                <input type="checkbox" name="is_custom_design" value="1"
                       @checked(old('is_custom_design', $product->is_custom_design))>
                Desain custom cake (bisa dipesan online)
            </label>
        </div>
        <div class="field">
            <input type="hidden" name="is_active" value="0">
            <label class="check">
                <input type="checkbox" name="is_active" value="1"
                       @checked(old('is_active', $product->is_active))>
                Tampilkan di katalog dan kasir
            </label>
        </div>
    </div>
</div>