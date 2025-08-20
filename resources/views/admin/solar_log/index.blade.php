@extends('layouts.back')

@section('style')
<link rel="stylesheet" href="{{ url('vendors/select2/select2.css') }}">
<link rel="stylesheet" href="{{ url('assets/css/select2-atlantis.css') }}">
<link rel="stylesheet" href="{{ url('vendors/ladda/ladda-themeless.min.css') }}">
<link rel="stylesheet" href="{{ url('vendors/jquery-confirm/jquery-confirm.css') }}">
<link rel="stylesheet" href="{{ url('vendors/datatables/datatables.min.css') }}">
@endsection

@section('konten')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Log Data Solar Panel</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Log Panel Surya</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0" id="dataTable">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Tegangan Masuk (Volt)</th>
                            <th>Tegangan Keluar (Volt)</th>
                            <th>Arus Masuk (Ampere)</th>
                            <th>Arus Keluar (Ampere)</th>
                            <th>Daya Masuk(Watt)</th>
                            <th>Daya Keluar (Watt)</th>
                            <th>Energi Hari Ini</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ url('assets/js/plugin/datatables/datatables.min.js') }}"></script>
<script>
$(document).ready(function () {
    $('#dataTable').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        ajax: {
            url : "{{ route('admin.solar_log') }}"
        },
        columnDefs: [{
            "defaultContent": "-",
            "targets": "_all"
        }],
        columns: [
            {
                data: 'logged_at',
                name: 'logged_at'
            },
            {
                data: 'voltage_in',
                name: 'voltage_in'
            },
            {
                data: 'voltage_out',
                name: 'voltage_out'
            },
            {
                data: 'current_in',
                name: 'current_in'
            },
            {
                data: 'current_out',
                name: 'current_out'
            },
            {
                data: 'power_in',
                name: 'power_in'
            },
            {
                data: 'power_out',
                name: 'power_out'
            },
            {
                data: 'energy_today',
                name: 'energy_today'
            },
            {
                data: 'status',
                name: 'status'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            },
        ],
        drawCallback: function (settings) {
            renderedEvent();
        }
    });

    // setInterval(function() {
    //     table.ajax.reload(null, false);
    // }, 5000);

    const reloadDT = () => {
        $('#dataTable').DataTable().ajax.reload();
    };

    const renderedEvent = () => {
       $.each($('.delete'), (i, deleteBtn) => {
                    $(deleteBtn).off('click')
                    $(deleteBtn).on('click', function() {
                        let {
                            deleteMessage,
                            deleteHref
                        } = $(this).data();
                        confirmation(deleteMessage, function() {
                            ajaxSetup()
                            $.ajax({
                                    url: deleteHref,
                                    method: 'delete',
                                    dataType: 'json'
                                })

                                .done(response => {
                                    let {
                                        message
                                    } = response
                                    $.snack('success', message, 3000);
                                    reloadDT();
                                })
                                .fail(error => {
                                    ajaxErrorHandlingSnack(error);
                                })
                        })
                    })
                })
    };
});
</script>
@endsection
