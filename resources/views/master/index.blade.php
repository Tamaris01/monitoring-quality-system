@extends('layouts.app')
@section('title','Master Data')
@section('content')
<div class="page-heading"><div><h1>Master Data</h1><p>Kelola data referensi yang digunakan pada form Production, LQC, dan QCA.</p></div></div>
<div class="row g-3">
@php($masters=[
 ['Line','lines','bi-diagram-3','Data jalur produksi'],
 ['Model','models','bi-box','Model produk'],
 ['Series','series','bi-upc-scan','Series berdasarkan model'],
 ['Shift','shifts','bi-clock','Pembagian shift kerja'],
 ['Inspection Area','areas','bi-geo','Area pemeriksaan'],
 ['Station','stations','bi-pin-map','Stasiun pemeriksaan'],
 ['Category','categories','bi-tags','Kategori defect'],
 ['Criteria','criterias','bi-list-check','Kriteria Major / Minor'],
 ['NG Description','ng-descriptions','bi-exclamation-circle','Deskripsi defect'],
 ['Inspection Type','inspection-types','bi-clipboard2-check','Jenis pemeriksaan QCA']
])
@foreach($masters as [$label,$slug,$icon,$desc])
<div class="col-sm-6 col-xl-4"><a href="{{ route('master.'.$slug.'.index') }}" class="card p-3 text-decoration-none h-100" style="color:inherit"><div class="d-flex align-items-center gap-3"><div class="stat-icon"><i class="bi {{ $icon }}"></i></div><div class="flex-grow-1"><div class="fw-bold">{{ $label }}</div><div class="small muted">{{ $desc }}</div></div><i class="bi bi-chevron-right muted"></i></div></a></div>
@endforeach
</div>
@endsection
