@extends('components.app')
@section('content')
    <div class="card">
        <div class="card-header bg-gradient-dark text-white">
            <a href="{{ route('pengaduanS') }}" class="btn text-white">
                <i class="fas fa-arrow-left mr-1"></i>
                Kembali
            </a>
        </div>

        <div class="card-body">
            <form action="" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label select2"><span class="text-danger">*</span>Kategori</label>
                        <select name="kategori_id" class="form-control is-invalid">
                            <option selected disabled>Pilih Kategori</option>
                            <option value=""></option>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label"><span class="text-danger">*</span>Lokasi</label>
                        <input type="text" name="lokasi" class="form-control is-invalid" rows="5" value="">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label"><span class="text-danger">*</span>Keterangan</label>
                        <textarea type="text" name="keterangan" class="form-control is-invalid" rows="5" value=""></textarea>
                    </div>
                </div>

                <button type="submit" class="btn btn-secondary">Kirim Pengaduan</button>
            </form>
        </div>
    </div>
@endsection
