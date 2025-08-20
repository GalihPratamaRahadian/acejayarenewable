@extends('layouts.back_customer')

@section('content')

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
