@extends('layouts.app')

@section('title', 'Tambah Production')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Tambah Production</h3>
            <p class="text-muted mb-0">
                Tambahkan data hasil produksi.
            </p>
        </div>

        <a href="{{ route('productions.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('productions.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Produksi</label>
                        <input type="date"
                            name="production_date"
                            class="form-control"
                            value="{{ old('production_date') }}"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Line</label>
                        <select name="line_id" class="form-select" required>
                            <option value="">Pilih Line</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Model</label>
                        <select name="model_id" class="form-select" required>
                            <option value="">Pilih Model</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Shift</label>
                        <select name="shift_id" class="form-select" required>
                            <option value="">Pilih Shift</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Target Produksi</label>
                        <input type="number"
                            name="target"
                            class="form-control"
                            min="0"
                            value="{{ old('target') }}"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Actual Produksi</label>
                        <input type="number"
                            name="actual"
                            class="form-control"
                            min="0"
                            value="{{ old('actual') }}"
                            required>
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('productions.index') }}"
                        class="btn btn-light">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Data
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection