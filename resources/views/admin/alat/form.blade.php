```blade
@if ($errors->any())
    <div class="alert alert-danger mb-3" role="alert">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="row g-3">
    @php
        $textInputs = [
            'nama_alat'  => 'Nama alat',
            'merk'       => 'Merk',
            'tahun_beli' => 'Tahun beli',
            'harga'      => 'Harga (Rp)',
        ];

        $selectInputs = [
            'jenis'   => $daftarJenis,
            'kondisi' => $daftarKondisi,
            'status'  => $daftarStatus,
        ];
    @endphp

    @foreach ($textInputs as $name => $label)
        <div class="col-md-4">
            <label for="{{ $name }}" class="form-label">{{ $label }}</label>
            <input id="{{ $name }}"
                   name="{{ $name }}"
                   type="{{ in_array($name, ['tahun_beli', 'harga']) ? 'number' : 'text' }}"
                   class="form-control @error($name) is-invalid @enderror"
                   value="{{ old($name, $alat->$name ?? '') }}">
        </div>
    @endforeach

    @foreach ($selectInputs as $name => $options)
        <div class="col-md-4">
            <label for="{{ $name }}" class="form-label">{{ ucfirst($name) }}</label>
            <select id="{{ $name }}"
                    name="{{ $name }}"
                    class="form-select @error($name) is-invalid @enderror">
                @foreach ($options as $option)
                    <option value="{{ $option }}" @selected(old($name, $alat->$name ?? '') == $option)>
                        {{ $option }}
                    </option>
                @endforeach
            </select>
        </div>
    @endforeach

    <div class="col-12">
        <label for="gambar" class="form-label">Gambar (jpg, png, webp, maks. 2 MB)</label>
        <input id="gambar"
               type="file"
               name="gambar"
               accept="image/*"
               class="form-control @error('gambar') is-invalid @enderror">
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea id="deskripsi"
                  name="deskripsi"
                  rows="3"
                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $alat->deskripsi ?? '') }}</textarea>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-main">Simpan</button>
        <a class="btn btn-soft" href="{{ route('admin.alat.index') }}">Batal</a>
    </div>
</div>

```