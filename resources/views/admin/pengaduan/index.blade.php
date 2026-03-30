@extends('components.app')
@section('content')
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between">
            <div class="mb-1 mr-1">
            </div>
        </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead class="bg-gradient-dark text-white text-center">
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Tanggal dan Waktu</th>
                            <th>Keterangan</th>
                            <th>Feedback</th>
                            <th>Status</th>
                            <th class="bi bi-gear-fill"></th>
                        </thead>

                        <tbody>
                            <tr class="text-center">
                                <td>1</td>
                                <td>Nama Siswa</td>
                                <td>Lab RPL</td>
                                <td>Lab atas</td>
                                <td> 2026-03-01 06:34:44</td>
                                <td>Internetnya lag buka youtube aja gabisa</td>
                                <td>Belum ada feedback dari admin</td>
                                <td>Menunggu</td>
                                <td>
                                    <button class="btn btn-sm btn-info mb-1 fas fa-eye" data-toggle="modal" data-target="#modalInfo"></button>
                                    <button class="btn btn-sm btn-primary mb-1 fas fa-comment" data-toggle="modal" data-target="#modalFeedback"></button>
                                    <button class="btn btn-sm btn-success mb-1 fas fa-check-circle" data-toggle="modal" data-target="#modalSelesai"></button>
                                </td>
                                @include('admin.pengaduan.modal')
                                @include('admin.pengaduan.modalFeedback')
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
    </div>
@endsection