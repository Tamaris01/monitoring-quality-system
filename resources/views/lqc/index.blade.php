@extends('layouts.app')
@section('title','LQC Inspection')
@section('content')
<div class="page-heading"><div><h1>LQC Inspection</h1><p>Kelola dan pantau data lqc inspection.</p></div><a href="{{ route('lqc.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Data</a></div>
<div class="card">
<div class="card-body border-bottom"><form method="GET" class="row g-2 align-items-end">
<div class="col-md-4"><label class="form-label">Pencarian</label><input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari data..."></div>
<div class="col-md-2"><label class="form-label">Tanggal</label><input type="date" name="date" value="{{ request('date') }}" class="form-control"></div>
<div class="col-auto"><button class="btn btn-primary"><i class="bi bi-search me-1"></i> Cari</button><a href="{{ route('lqc.index') }}" class="btn btn-light">Reset</a></div></form></div>
<div class="table-responsive"><table class="table table-hover"><thead><tr><th>Tanggal</th><th>Model</th><th>Series</th><th>Shift</th><th>Area</th><th>Station</th><th>QTY Check</th><th>Total Defect</th><th>Dibuat</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse($items as $item)<tr><td><td>{{ $item->inspection_date->format('d/m/Y') }}</td></td><td><td class='fw-semibold'>{{ $item->model->name }}</td></td><td><td>{{ $item->series->name }}</td></td><td><td>{{ $item->shift->name }}</td></td><td><td>{{ $item->area->name }}</td></td><td><td>{{ $item->station->name }}</td></td><td><td>{{ number_format($item->qty_check) }}</td></td><td><td><span class='badge-soft'>{{ number_format($item->defects_sum_total_defect ?? $item->defects->sum('total_defect')) }}</span></td></td><td>{{ $item->created_at?->format('d/m/Y') }}</td><td class="text-end"><div class="d-inline-flex gap-1"><a href="{{ route('lqc.edit',$item) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a><form method="POST" action="{{ route('lqc.destroy',$item) }}" onsubmit="return confirm('Yakin ingin menghapus data ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></div></td></tr>
@empty<tr><td colspan="10" class="text-center py-4 muted">Belum ada data.</td></tr>@endforelse
</tbody></table></div><div class="card-body">{{ $items->withQueryString()->links() }}</div></div>
@endsection
