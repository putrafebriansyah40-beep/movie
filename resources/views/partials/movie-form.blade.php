<div class="mb-3">
    <label for="judul" class="form-label">Judul:</label>
    <input type="text" class="form-control" id="judul" name="judul"
           value="{{ $movie->judul ?? old('judul') }}" required>
</div>
<div class="mb-3">
    <label for="category_id" class="form-label">Kategori:</label>
    <select name="category_id" id="category_id" class="form-select" required>
        <option value="">Pilih Kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                {{ isset($movie) && $movie->category_id == $category->id ? 'selected' : '' }}>
                {{ $category->nama_kategori }}
            </option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label for="sinopsis" class="form-label">Sinopsis:</label>
    <textarea class="form-control" id="sinopsis" name="sinopsis"
              rows="4" required>{{ $movie->sinopsis ?? old('sinopsis') }}</textarea>
</div>
<div class="mb-3">
    <label for="tahun" class="form-label">Tahun:</label>
    <input type="number" class="form-control" id="tahun" name="tahun"
           value="{{ $movie->tahun ?? old('tahun') }}" required>
</div>
<div class="mb-3">
    <label for="pemain" class="form-label">Pemain:</label>
    <input type="text" class="form-control" id="pemain" name="pemain"
           value="{{ $movie->pemain ?? old('pemain') }}" required>
</div>
<div class="mb-3">
    <label for="foto_sampul" class="form-label">Foto Sampul:</label>
    <input type="file" class="form-control" id="foto_sampul" name="foto_sampul"
           {{ isset($movie) ? '' : 'required' }}>
</div>
