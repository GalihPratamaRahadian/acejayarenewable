@extends('layouts.back')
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
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Daftar Pembayaran Pelanggan</h1>
        </div>
        <!-- Page Heading -->
        <div class="dropdown-divider"></div>
        <form id="formFilter">
            <div class="row">
                <div class="col-6">
                    <div class="form-group">
                        <label for="type_filter" class="form-label text-danger">Filter Status Pembayaran</label>
                        <select class="form-control" name="type_filter" id="type_filter" aria-label="" style="width: 100%;">
                            <option value="all" selected>Semua Status</option>
                            <option value="Lunas">Lunas</option>
                            <option value="Pending">Pending</option>
                        </select>
                        <span class="invalid-feedback"></span>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="status_filter" class="form-label text-danger">Filter Metode Pembayaran</label>
                        <select class="form-control" name="status_filter" aria-label="" style="width: 100%;">
                            <option value="all" selected>Semua Jenis Pembayaran</option>
                            <option value="Cash">Cash</option>
                            <option value="Transfer">Transfer Bank</option>
                            <option value="Indomart">Indomart</option>
                            <option value="Alfamart">Alfamart</option>
                        </select>
                        <span class="invalid-feedback"></span>
                    </div>
                </div>
            </div>
        </form>
        <div class="d-flex justify-content-between mb-3">
            <div class="text-right">
                <button type="button" id="#" class="btn btn-warning mr-1"><i class="fa fa-download"></i> Export</button>
            </div>
        </div>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Pembayaran Pelanggan</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0" id="dataTable">
                        <thead>
                            <tr>
                                <th>Tanggal Dibuat</th>
                                <th>Tanggal Pembayaran</th>
                                <th>Nama Pelanggan</th>
                                <th>Paket Yang Diambil</th>
                                <th>Harga</th>
                                <th>Jumlah KWh</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>

    </div>
    <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->
@endsection
