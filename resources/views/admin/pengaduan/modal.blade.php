<div class="modal fade" id="modalInfo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header justify-content-between bg-info text-white">
                <h5 class="modal-title" id="exampleModalLabel">
                    Detail Pengaduan
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-white text-3xl">&times;</span>
                </button>
            </div>

            <div class="modal-body text-left">
                <strong>Data Siswa</strong>

                <div class="row">
                    <div class="col-4">Id Siswa</div>
                    <div class="col-6">: </div>
                </div>

                <div class="row">
                    <div class="col-4">Username Siswa</div>
                    <div class="col-6">: </div>
                </div>

                <div class="row">
                    <div class="col-4">Nama Siswa</div>
                    <div class="col-6">: </div>
                </div>

                <div class="row">
                    <div class="col-4">NIS Siswa</div>
                    <div class="col-6">: </div>
                </div>

                <div class="row">
                    <div class="col-4">Kelas Siswa</div>
                    <div class="col-6">: </div>
                </div>

                <div class="row">
                    <div class="col-4">Jurusan Siswa</div>
                    <div class="col-6">: </div>
                </div>
            </div>

            <div class="modal-body text-left">
                <strong>Data Pengaduan Siswa</strong>

                <div class="row">
                    <div class="col-4">Kategori Pengaduan</div>
                    <div class="col-6">: </div>
                </div>

                <div class="row">
                    <div class="col-4">Lokasi</div>
                    <div class="col-6">: </div>
                </div>

                <div class="row">
                    <div class="col-4">Tanggal dan Waktu Pengaduan</div>
                    <div class="col-6">: </div>
                </div>

                <div class="row">
                    <div class="col-4">Keterangan</div>
                    <div class="col-6">: </div>
                </div>

                <div class="row">
                    <div class="col-4">Keterangan</div>
                    <div class="col-6">:
                        @if ('Menunggu')
                            <span class="badge bg-secondary">Menunggu</span>
                        @elseif ('Proses')
                            <span class="badge bg-warning">Proses</span>
                        @elseif ('Selesai')
                            <span class="badge bg-success">Selesai</span>
                        @endif
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">Feedback</div>
                    <div class="col-6">:
                        @if ('ada pengaduan')
                            <span>ada feedback</span>
                        @else
                            <span>Belum ada feedback dari Admin.</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modalSelesai" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header justify-content-between bg-success text-white">
                <h5 class="modal-title" id="exampleModalLabel">
                    Penyelesaian status pengaduan
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-white text-3xl">&times;</span>
                </button>
            </div>

            <div class="card-body mb-3 text-lg">
                <strong>Detail Pengaduan Siswa</strong>
                <div class="row">
                    <div class="col-2">Nama Siswa</div>
                    <div class="col-8">: Nama Siswa</div>
                </div>

                <div class="row">
                    <div class="col-2">Kategori</div>
                    <div class="col-8">: Kategori</div>
                </div>

                <div class="row">
                    <div class="col-2">Lokasi</div>
                    <div class="col-8">: Lokasi</div>
                </div>

                <div class="row">
                    <div class="col-2">Tanggal dan Waktu</div>
                    <div class="col-8">: Tanggal pengaduan</div>
                </div>

                <div class="row">
                    <div class="col-2">Keterangan</div>
                </div>

                <div class="row">
                    <div class="col-2">Status</div>
                    <div class="col-8">:
                        @if ('Menunggu')
                            <span class="badge bg-secondary">Menunggu</span>
                        @elseif ('Proses')
                            <span class="badge bg-warning">Proses</span>
                        @elseif ('Selesai')
                            <span class="badge bg-success">Selesai</span>
                        @endif
                    </div>
                </div>
                @if ('ada feedback')
                    <div class="row">
                        <div class="col-2">Feedback</div>
                        <div class="col-8">: Ada feedback</div>
                    </div>
                @endif
            </div>
            <div class="modal-body">
                <form action="" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-12">
                            <label class="form-label"><span class="text-danger">*</span>Feedback</label>
                            <textarea type="text" name="feedback" class="form-control is-invalid" rows="5" value=""></textarea>
                        </div>
                    </div>

                    <div class="alert alert-success mt-2" role="alert">Untuk mengubah status pengaduan menjadi <b>selesai</b>, silahkan isi feedback terlebih dahulu</div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success btn-sm">Kirim Feedback</button>
                    </div>
                </form>
            </div>
    </div>
</div>
</div>
