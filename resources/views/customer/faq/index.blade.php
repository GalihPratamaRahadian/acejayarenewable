@extends('layouts.back_customer')
@section('style')
    <link rel="stylesheet" href="{{ url('vendors/select2/select2.css') }}">
    <link rel="stylesheet" href="{{ url('assets/css/select2-atlantis.css') }}">
    <link rel="stylesheet" href="{{ url('vendors/ladda/ladda-themeless.min.css') }}">
    <link rel="stylesheet" href="{{ url('vendors/jquery-confirm/jquery-confirm.css') }}">
    <link rel="stylesheet" href="{{ url('vendors/datatables/datatables.min.css') }}">
@endsection

@section('konten')
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">FAQ</h1>
        </div>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">FAQ</h6>
            </div>
            <div class="card-body">
                <div class="form">
                    <div class="form-group">
                        <label for="">Q : Apa perbedaan antara website statis dan dinamis?</label>

                        <label for="">P : Website statis adalah situs web yang kontennya tidak berubah-ubah. Halaman disimpan dalam bentuk HTML langsung dan tidak tergantung pada database.

Website dinamis adalah situs yang kontennya dapat berubah tergantung data (biasanya dari database) atau interaksi pengguna. Contoh: website e-commerce, media sosial.</label>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->
@endsection
