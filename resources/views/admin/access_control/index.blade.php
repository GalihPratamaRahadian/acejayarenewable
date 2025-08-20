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
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Perangkat</h1>
            <button class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal"
                data-bs-target="#modalCreate">
                <i class="fas fa-circle-plus fa-sm text-white-50"></i> Tambah</button>
        </div>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Akses</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0" id="dataTable">
                        <thead>
                            <tr>
                                <th>Device Name</th>
                                <th>IP Address</th>
                                <th>Port</th>
                                <th>Username</th>
                                <th>Notes</th>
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

@section('modal')
    <div class="modal fade" id="modalCreate" tabindex="-1" aria-labelledby="modalCreateLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalCreateLabel">Tambah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">Kolom bertanda <span class="text-danger">*</span> wajib diIsi</div>
                    <form id="formCreate">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="col-form-label">Device Name:<span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="device_name" id="device_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="name" class="col-form-label">IP Address:<span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="ip_address" id="ip_address" required>
                        </div>
                        <div class="mb-3">
                            <label for="port" class="col-form-label">Port:<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="port" id="port" required>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="col-form-label">Username:<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="username" id="username"required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="col-form-label">Password:<span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="password" id="password"required>
                        </div>
                        <div class="mb-3">
                            <label for="notes" class="col-form-label">Notes:</label>
                            <textarea class="form-control" name="notes" id="notes" required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-primary">Tambah</button>
                        </div>
                </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalUpdate" tabindex="-1" aria-labelledby="modalUpdateLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalUpdateLabel">Update</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">Kolom bertanda <span class="text-danger">*</span> wajib diIsi</div>
                    <form id="formUpdate">
                        @csrf
                        <div class="mb-3">
                            <label for="device_name" class="col-form-label">Device Name:<span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="device_name" id="device_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="ip_address" class="col-form-label">IP Address:<span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="ip_address" id="ip_address" required>
                        </div>
                        <div class="mb-3">
                            <label for="port" class="col-form-label">Port:<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="port" id="port" required>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="col-form-label">Username:<span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="username" id="username"required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="col-form-label">Password:<span
                                    class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="password" id="password"required>
                        </div>
                        <div class="mb-3">
                            <label for="notes" class="col-form-label">Notes:</label>
                            <textarea type="text" class="form-control" name="notes" id="notes" required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                </div>
                </form>
            </div>
        </div>
    </div>
@endsection


@section('scripts')
    <script src="{{ url('vendors/select2/select2.min.js') }}"></script>
    <script src="{{ url('assets/js/plugin/datatables/datatables.min.js') }}"></script>
    <script src="{{ url('vendors/ladda/spin.min.js') }}"></script>
    <script src="{{ url('vendors/ladda/ladda.min.js') }}"></script>
    <script src="{{ url('vendors/ladda/ladda.jquery.min.js') }}"></script>
    <script src="{{ url('vendors/jquery-confirm/jquery-confirm.js') }}"></script>
    <script src="{{ url('vendors/bootstrap-5-toast-snackbar/src/toast.js') }}"></script>
    <script>
        $(document).ready(function() {
            const $modalCreate = $('#modalCreate');
            const $modalUpdate = $('#modalUpdate');
            const $formCreate = $('#formCreate');
            const $formUpdate = $('#formUpdate');
            const $formCreateSubmitBtn = $formCreate.find(`[type="submit"]`).ladda();
            const $formUpdateSubmitBtn = $formUpdate.find(`[type="submit"]`).ladda();

            $modalCreate.on('shown.bs.modal', function() {
                $modalCreate.find(`[name="device_name"]`).focus();
            })

            $modalUpdate.on('shown.bs.modal', function() {
                $modalUpdate.find(`[name="device_name"]`).focus();
            })
            $('#dataTable').DataTable({
                processing: true,
                serverSide: true,
                "bDestroy": true,
                autoWidth: false,
                ajax: {
                    url: "{{ route('admin.access-control-device') }}"
                },
                columnDefs: [{
                    "defaultContent": "-",
                    "targets": "_all",
                }],
                columns: [{
                        data: "device_name",
                        name: "device_name",
                    },
                    {
                        data: "ip_address",
                        name: "ip_address",
                    },
                    {
                        data: "port",
                        name: "port",
                    },
                    {
                        data: "username",
                        name: "username",
                    },
                    {
                        data: "notes",
                        name: "notes",
                    },
                    {
                        data: "action",
                        name: "action",
                        orderable: false,
                        searchable: false,
                    },
                ],
                drawCallback: settings => {
                    renderedEvent();
                }


            })
            const reloadDT = () => {
                $('#dataTable').DataTable().ajax.reload();
            }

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

                $.each($('.edit'), (i, editBtn) => {
                    $(editBtn).off('click')
                    $(editBtn).on('click', function() {
                        let {

                            editHref,
                            getHref

                        } = $(this).data();
                        $.get({

                                url: getHref,
                                dataType: 'json'
                            })

                            .done(response => {
                                let {
                                    AccessControlDevice
                                } = response;
                                console.log(AccessControlDevice);
                                clearInvalid();
                                $modalUpdate.modal('show')
                                $formUpdate.attr('action', editHref)
                                $formUpdate.find(`[name="device_name"]`).val(
                                    AccessControlDevice
                                    .device_name);
                                $formUpdate.find(`[name="ip_address"]`).val(
                                    AccessControlDevice
                                    .ip_address);
                                $formUpdate.find(`[name="port"]`).val(AccessControlDevice
                                    .port);
                                $formUpdate.find(`[name="username"]`).val(
                                    AccessControlDevice.username);
                                $formUpdate.find(`[name="notes"]`).val(AccessControlDevice
                                    .notes);


                                formSubmit(
                                    $modalCreate,
                                    $formUpdate,
                                    $formCreateSubmitBtn,
                                    editHref,
                                    'put',
                                    () => {
                                        $modalUpdate.modal('hide')
                                    }

                                );
                            })
                            .fail(error => {
                                ajaxErrorHandlingSnack(error);

                            })
                    })
                })
            }

            const clearFormCreate = () => {
                $formCreate[0].reset();
            }


            const formSubmit = ($modal, $form, $submit, $href, $method, $addedAction = null) => {
                $form.off('submit')
                $form.on('submit', function(e) {
                    e.preventDefault();
                    clearInvalid();

                    let formData = $(this).serialize();
                    $submit.ladda('start');

                    ajaxSetup();
                    $.ajax({
                        url: $href,
                        method: $method,
                        data: formData,
                        dataType: 'json',
                    }).done(response => {
                        let {
                            message
                        } = response;
                        $.snack('success', message, 3000);
                        reloadDT();
                        clearFormCreate();
                        $submit.ladda('stop');
                        $modal.modal('hide');

                        if ($addedAction !== null) {
                            $addedAction();

                        }
                    }).fail(error => {
                        $submit.ladda('stop');
                        ajaxErrorHandlingSnack(error, $form);
                    })
                })
            }

            formSubmit(
                $modalCreate,
                $formCreate,
                $formCreateSubmitBtn,
                `{{ route('admin.access-control-device.store') }}`,
                'post',
                () => {
                    clearFormCreate()
                }
            )
        })
    </script>
@endsection
