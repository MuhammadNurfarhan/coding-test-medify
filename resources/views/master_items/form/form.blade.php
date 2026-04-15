<form method="POST" enctype="multipart/form-data">
    @csrf
    @if($method == 'edit')
    <div class="form-group">
        <label>Kode Barang</label>
        <input type="text" class="form-control" name="kode_barang" required readonly value="{{$item->kode ?? ''}}">
    </div>
    @endif

    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control" name="nama" required  value="{{$item->nama ?? ''}}">
    </div>

    <div class="form-group">
        <label>Harga Beli</label>
        <input type="number" class="form-control" name="harga_beli" required  value="{{$item->harga_beli ?? ''}}">
    </div>

    <div class="form-group">
        <label>Laba (dalam persen)</label>
        <input type="number" class="form-control" name="laba" required  value="{{$item->laba ?? ''}}">
    </div>

    @php $selected = $item->supplier ?? ''; @endphp
    <div class="form-group">
        <label>Supplier</label>
        <select class="form-control" required name="supplier">
            <option @if($selected == '') selected @endif value="">--Pilih--</option>
            <option @if($selected == 'Tokopaedi') selected @endif>Tokopaedi</option>
            <option @if($selected == 'Bukulapuk') selected @endif>Bukulapuk</option>
            <option @if($selected == 'TokoBagas') selected @endif>TokoBagas</option>
            <option @if($selected == 'E Commurz') selected @endif>E Commurz</option>
            <optio @if($selected == 'Blublu') selected @endif>Blublu</option>
        </select>
    </div>

    @php $selected = $item->jenis ?? ''; @endphp
    <div class="form-group">
        <label>Jenis</label>
        <select class="form-control" required name="jenis">
            <option @if($selected == '') selected @endif value="">--Pilih--</option>
            <option @if($selected == 'Obat') selected @endif>Obat</option>
            <option @if($selected == 'Alkes') selected @endif>Alkes</option>
            <option @if($selected == 'Matkes') selected @endif>Matkes</option>
            <optio @if($selected == 'Umum') selected @endif>Umum</option>
            <optio @if($selected == 'ATK') selected @endif>ATK</option>
        </select>
    </div>

    <div class="form-group">
        <label>Kategori</label>
        <select class="form-control" name="categories[]" multiple>
            @foreach($kategoris as $kategori)
                <option value="{{ $kategori->id }}" 
                    @if(isset($item->categories) && $item->categories->contains($kategori->id)) 
                        selected 
                    @endif>
                    {{ $kategori->nama }} ({{ $kategori->kode }})
                </option>
            @endforeach
        </select>
        <small class="text-muted">Tahan Ctrl/Cmd untuk memilih lebih dari satu kategori.</small>
    </div>

    <div class="form-group">
        <label>Foto</label>
        @if(isset($item->foto) && $item->foto)
            <div class="mb-2">
                <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto {{ $item->nama }}" class="img-thumbnail" style="max-width: 200px;">
            </div>
        @endif
        <input type="file" class="form-control" name="foto" accept="image/*">
        <small class="text-muted">Format yang didukung: JPG, PNG, GIF. Maksimal 2MB.</small>
    </div>

    <button class="btn btn-primary mt-3">Submit</button>

</form>
