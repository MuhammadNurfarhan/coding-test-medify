@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('master-items/form/new')}}" class="btn btn-secondary">+ Master Items Baru</a>
            </div>
            <div class="card">
                <div class="card-header">Daftar Master Items</div>
                <div class="d-flex gap-2">
                    <!-- ✅ Tombol Export CSV -->
                    <a href="{{ route('master-items.export', [
                            'kode' => request('kode'),
                            'nama' => request('nama'),
                            'hargamin' => request('hargamin'),
                            'hargamax' => request('hargamax'),
                        ]) }}"
                    class="btn btn-success btn-sm"
                    title="Download sebagai CSV (Excel)">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export Excel (.csv)
                    </a>
                </div>

                <div class="card-body">
                    @include('master_items.index.filter')
                    @include('master_items.index.table')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@include('master_items.index.js')
@endsection
