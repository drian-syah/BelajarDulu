@extends('components.app')
@section('content')
    <div class="card">
        <div class="card-header bg-gradient-dark text-white">
            <a href="{{ route('Kategori') }}" class="btn text-white">
                <i class="fas fa-arrow-left mr-1"></i>
                Kembali
            </a>
        </div>

        <div class="card-body">
            <form action="" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label"><span class="text-danger">*</span>Nama Kategori</label>
                        <input type="text" name="nama" class="form-control is-invalid" value="">
                    </div>
                </div>

                <button type="submit" class="btn btn-secondary">Kirim Pengaduan</button>
            </form>
        </div>
    </div>
@endsection