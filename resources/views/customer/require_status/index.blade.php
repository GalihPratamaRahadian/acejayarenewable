@extends('layouts.back_customer')
@section('style')
    <link rel="stylesheet" href="{{ url('vendors/select2/select2.css') }}">
    <link rel="stylesheet" href="{{ url('assets/css/select2-atlantis.css') }}">
    <link rel="stylesheet" href="{{ url('vendors/ladda/ladda-themeless.min.css') }}">
    <link rel="stylesheet" href="{{ url('vendors/jquery-confirm/jquery-confirm.css') }}">
    <link rel="stylesheet" href="{{ url('vendors/datatables/datatables.min.css') }}">
@endsection

@section('konten')
    <!-- Begin Page Content -->
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Status Permohonan</h1>
        </div>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Status Permohonan</h6>
            </div>
            <div class="card-body">
                <div class="form">
                    <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0" id="dataTable">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>09-12-2024</td>
                                <td class="text-success">Permohonan Diterima</td>
                                <td><button>...</button></td>
                            </tr>
                            <tr>
                                <td>10-12-2024</td>
                                <td class="text-warning">Menunggu Pemasangan</td>
                                <td><button>...</button></td>
                            </tr>
                            <tr>
                                <td>11-12-2024</td>
                                <td class="text-secondary">Proses Pemasangan</td>
                                <td><button>...</button></td>
                            </tr>
                            <tr>
                                <td>12-12-2024</td>
                                <td class="text-primary">Pemasangan Selesai</td>
                                <td><button>...</button></td>
                            </tr>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->
@endsection
