@extends('layouts.app')

@section('title', 'Edit Master Line')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Edit Master Line</h3>
            <p class="text-muted mb-0">
                Perbarui informasi line produksi.
            </p>
        </div>

        <a href="{{ route('master.lines.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold">Informasi Line</h6>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('master.lines.update', $item->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-8">
                        <label class="form-label fw-semibold">
                            Nama Line <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $item->name) }}"
                            placeholder="Contoh: Assembly Line 1"
                            required>

                        @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Status <span class="text-danger">*</span>
                        </label>

                        <select
                            name="is_active"
                            class="form-select @error('is_active') is-invalid @enderror"
                            required>
                            <option value="1"
                                {{ old('is_active', $item->is_active) == 1 ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="0"
                                {{ old('is_active', $item->is_active) == 0 ? 'selected' : '' }}>
                                Nonaktif
                            </option>
                        </select>

                        @error('is_active')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('master.lines.index') }}"
                        class="btn btn-light">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>
@endsection