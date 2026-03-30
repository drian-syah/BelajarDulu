<div class="modal fade" id="modalFeedback" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header justify-content-between text-dark">
                <h5 class="modal-title" id="exampleModalLabel">Feedback dan update status
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-dark text-3xl">&times;</span>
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

                    <div class="alert alert-info mt-2" role="alert">Untuk mengubah status pengaduan menjadi <b>proses</b>, silahkan isi feedback terlebih dahulu</div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-secondary btn-sm">Kirim Feedback</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
