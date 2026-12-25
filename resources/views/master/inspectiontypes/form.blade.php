@extends('layouts.app')
@section('title',isset($item)?'Edit Master Inspection Type':'Tambah Master Inspection Type')
@section('content')
<div class="page-heading"><div><h1>{{ isset($item) ? 'Edit Master Inspection Type' : 'Tambah Master Inspection Type' }}</h1><p>Isi data master dengan benar.</p></div><a href="{{ route('master.inspection-types.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i>Kembali</a></div>
<div class="card"><div class="card-header">Informasi Inspection Type</div><div class="card-body"><form method="POST" action="{{ isset($item) ? route('master.inspection-types.update',$item) : route('master.inspection-types.store') }}">@csrf @isset($item) @method('PUT') @endisset
<div class="row g-3"><div class="col-md-6"><label class="form-label">Nama Jenis Pemeriksaan</label><input name="name" class="form-control" value="{{ old('name',$item->name ?? '') }}" required maxlength="180"></div>
<div class="col-md-6"><label class="form-label">Status</label><select name="is_active" class="form-select"><option value="1" @selected(old('is_active',$item->is_active ?? 1)==1)>Aktif</option><option value="0" @selected(old('is_active',$item->is_active ?? 1)==0)>Nonaktif</option></select></div></div><div class="d-flex justify-content-end gap-2 mt-4"><a href="{{ route('master.inspection-types.index') }}" class="btn btn-light">Batal</a><button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button></div></form></div></div>
@endsection
