<form method="POST">
    @csrf
    @if($method == 'edit')
    <div class="form-group">
        <label>ID</label>
        <input type="text" class="form-control" readonly value="{{$item->id ?? ''}}">
    </div>
    @endif

    <div class="form-group">
        <label>Kode</label>
        <input type="text" class="form-control" name="kode" required value="{{$item->kode ?? ''}}">
    </div>

    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control" name="nama" required value="{{$item->nama ?? ''}}">
    </div>

    <button class="btn btn-primary mt-3">Submit</button>

</form>
