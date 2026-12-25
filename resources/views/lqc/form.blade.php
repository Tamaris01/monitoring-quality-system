@extends('layouts.app')
@section('title', isset($item) ? 'Edit LQC' : 'Tambah LQC')
@section('content')
<div class="page-heading"><div><h1>{{ isset($item) ? 'Edit Pemeriksaan LQC' : 'Tambah Pemeriksaan LQC' }}</h1><p>Isi informasi pemeriksaan dan tambahkan satu atau beberapa detail defect.</p></div><a href="{{ route('lqc.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i>Kembali</a></div>
<form method="POST" action="{{ isset($item) ? route('lqc.update',$item) : route('lqc.store') }}">@csrf @isset($item) @method('PUT') @endisset
<div class="card mb-3"><div class="card-header">Informasi Pemeriksaan</div><div class="card-body"><div class="row g-3">
<div class="col-md-4"><label class="form-label">Tanggal</label><input type="date" name="inspection_date" class="form-control" value="{{ old('inspection_date',isset($item)?$item->inspection_date->format('Y-m-d'):date('Y-m-d')) }}" required></div>
@foreach([['model_id','Model',$models],['series_id','Series',$series],['shift_id','Shift',$shifts],['area_id','Inspection Area',$areas],['station_id','Station',$stations]] as [$field,$label,$options])
<div class="col-md-4"><label class="form-label">{{ $label }}</label><select name="{{ $field }}" class="form-select" required><option value="">Pilih {{ $label }}</option>@foreach($options as $option)<option value="{{ $option->id }}" @selected(old($field,$item->$field ?? '')==$option->id)>{{ $option->name }}</option>@endforeach</select></div>
@endforeach
<div class="col-md-4"><label class="form-label">Check By</label><input name="check_by" class="form-control" value="{{ old('check_by',$item->check_by ?? auth()->user()->name) }}"></div>
<div class="col-md-4"><label class="form-label">QTY Check</label><input type="number" min="1" name="qty_check" class="form-control" value="{{ old('qty_check',$item->qty_check ?? 1) }}" required></div>
<div class="col-12"><label class="form-label">Remark</label><textarea name="remark" class="form-control" rows="2">{{ old('remark',$item->remark ?? '') }}</textarea></div>
</div></div></div>
<div class="card"><div class="card-header d-flex justify-content-between align-items-center">Detail Defect <button type="button" class="btn btn-sm btn-outline-primary" id="addDefect"><i class="bi bi-plus-lg"></i> Tambah Defect</button></div>
<div class="card-body"><div id="defectRows">
@php($oldDefects=old('defects',isset($item)?$item->defects->toArray():[[]]))
@foreach($oldDefects as $i=>$defect)
<div class="row g-2 align-items-end defect-row border-bottom pb-3 mb-3">
<div class="col-md-3"><label class="form-label">Category</label><select name="defects[{{ $i }}][category_id]" class="form-select" required><option value="">Pilih</option>@foreach($categories as $x)<option value="{{ $x->id }}" @selected(($defect['category_id'] ?? '')==$x->id)>{{ $x->name }}</option>@endforeach</select></div>
<div class="col-md-2"><label class="form-label">Criteria</label><select name="defects[{{ $i }}][criteria_id]" class="form-select" required><option value="">Pilih</option>@foreach($criterias as $x)<option value="{{ $x->id }}" @selected(($defect['criteria_id'] ?? '')==$x->id)>{{ $x->name }}</option>@endforeach</select></div>
<div class="col-md-3"><label class="form-label">NG Description</label><select name="defects[{{ $i }}][ng_description_id]" class="form-select" required><option value="">Pilih</option>@foreach($ngDescriptions as $x)<option value="{{ $x->id }}" @selected(($defect['ng_description_id'] ?? '')==$x->id)>{{ $x->name }}</option>@endforeach</select></div>
<div class="col-md-1"><label class="form-label">Qty</label><input type="number" min="1" name="defects[{{ $i }}][total_defect]" class="form-control" value="{{ $defect['total_defect'] ?? 1 }}" required></div>
<div class="col-md-2"><label class="form-label">Root Cause</label><input name="defects[{{ $i }}][root_cause]" class="form-control" value="{{ $defect['root_cause'] ?? '' }}"></div>
<div class="col-md-1"><button type="button" class="btn btn-outline-danger remove-defect w-100"><i class="bi bi-trash"></i></button></div>
</div>
@endforeach
</div><div class="d-flex justify-content-end gap-2 mt-3"><a href="{{ route('lqc.index') }}" class="btn btn-light">Batal</a><button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Pemeriksaan</button></div></div></div>
</form>
<template id="defectTemplate"><div class="row g-2 align-items-end defect-row border-bottom pb-3 mb-3">
<div class="col-md-3"><label class="form-label">Category</label><select data-name="category_id" class="form-select" required><option value="">Pilih</option>@foreach($categories as $x)<option value="{{ $x->id }}">{{ $x->name }}</option>@endforeach</select></div>
<div class="col-md-2"><label class="form-label">Criteria</label><select data-name="criteria_id" class="form-select" required><option value="">Pilih</option>@foreach($criterias as $x)<option value="{{ $x->id }}">{{ $x->name }}</option>@endforeach</select></div>
<div class="col-md-3"><label class="form-label">NG Description</label><select data-name="ng_description_id" class="form-select" required><option value="">Pilih</option>@foreach($ngDescriptions as $x)<option value="{{ $x->id }}">{{ $x->name }}</option>@endforeach</select></div>
<div class="col-md-1"><label class="form-label">Qty</label><input type="number" min="1" data-name="total_defect" value="1" class="form-control" required></div>
<div class="col-md-2"><label class="form-label">Root Cause</label><input data-name="root_cause" class="form-control"></div>
<div class="col-md-1"><button type="button" class="btn btn-outline-danger remove-defect w-100"><i class="bi bi-trash"></i></button></div></div></template>
@endsection
@push('scripts')
<script>
let defectIndex={{ count($oldDefects) }};
document.getElementById('addDefect').addEventListener('click',()=>{const node=document.getElementById('defectTemplate').content.cloneNode(true);node.querySelectorAll('[data-name]').forEach(el=>{el.name=`defects[${defectIndex}][${el.dataset.name}]`;});document.getElementById('defectRows').appendChild(node);defectIndex++;});
document.addEventListener('click',e=>{if(e.target.closest('.remove-defect')){const rows=document.querySelectorAll('.defect-row');if(rows.length>1)e.target.closest('.defect-row').remove();}});
</script>
@endpush
