@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="form-group mb-2">
                <a href="{{url('kategoris')}}" class="btn btn-secondary">Kembali ke Daftar Kategori</a>
            </div>
            <div class="card">
                <!-- <div class="card-header">Detail Kategori</div> -->
                 <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4>Detail Kategori: {{ $data->nama }}</h4>

                    <!-- ✅ Tombol Download PDF -->
                    <a href="{{ route('kategoris.print', $data->id) }}" class="btn btn-danger btn-sm" target="_blank">
                        <i class="bi bi-file-earmark-pdf me-1"></i>Download PDF
                    </a>
                </div>

                <div class="card-body">
                    <h5 class="mb-3">Informasi Kategori</h5>
                    <table class="mb-4">
                        <tr>
                            <th style="width: 150px;">Kode</th>
                            <td>:</td>
                            <td>{{$data->kode}}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>:</td>
                            <td>{{$data->nama}}</td>
                        </tr>
                    </table>

                    <hr>

                    <h5 class="mb-3">Items dalam Kategori Ini</h5>
                    @if($data->masterItems->count() > 0)
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Jenis</th>
                                    <th>Harga Beli</th>
                                    <th>Supplier</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data->masterItems as $item)
                                <tr>
                                    <td>{{$item->kode}}</td>
                                    <td>{{$item->nama}}</td>
                                    <td>{{$item->jenis}}</td>
                                    <td>{{$item->harga_beli}}</td>
                                    <td>{{$item->supplier}}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted">Tidak ada item dalam kategori ini.</p>
                    @endif

                    <a class="btn btn-info" href="{{url('kategoris/form/edit')}}/{{$data->id}}">Edit Kategori</a>
                    <a class="btn btn-danger" href="{{url('kategoris/delete')}}/{{$data->id}}" onclick="return confirm('Are you sure you want to delete this category?');">Delete</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection
