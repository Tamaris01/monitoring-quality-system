@extends('layouts.app')
@section('title','QCA Inspection')
@section('content')
<div class="page-heading"><div><h1>QCA Inspection</h1><p>Kelola dan pantau data qca inspection.</p></div><a href="{{ route('qca.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Data</a></div>
<div class="card">
<div class="card-body border-bottom"><form method="GET" class="row g-2 align-items-end">
<div class="col-md-4"><label class="form-label">Pencarian</label><input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari data..."></div>

<div class="col-auto"><button class="btn btn-primary"><i class="bi bi-search me-1"></i> Cari</button><a href="{{ route('qca.index') }}" class="btn btn-light">Reset</a></div></form></div>
<div class="table-responsive"><table class="table table-hover"><thead><tr><th>Tanggal</th><th>Jenis</th><th>Shift</th><th>Line</th><th>Model</th><th>Prod Build</th><th>Sampling</th><th>Lot Rejected</th><th>Major</th><th>Minor</th><th>Dibuat</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse($items as $item)<tr><td><td>{{ $item->inspection_date->format('d/m/Y') }}</td></td><td><td>{{ $item->inspectionType->name }}</td></td><td><td>{{ $item->shift->name }}</td></td><td><td>{{ $item->line->name }}</td></td><td><td class='fw-semibold'>{{ $item->model->name }}</td></td><td><td>{{ number_format($item->prod_build) }}</td></td><td><td>{{ number_format($item->sampling) }}</td></td><td><td>{{ number_format($item->lot_rejected) }}</td></td><td><td>{{ number_format($item->major) }}</td></td><td><td>{{ number_format($item->minor) }}</td></td><td>{{ $item->created_at?->format('d/m/Y') }}</td><td class="text-end"><div class="d-inline-flex gap-1"><a href="{{ route('qca.edit',$item) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a><form method="POST" action="{{ route('qca.destroy',$item) }}" onsubmit="return confirm('Yakin ingin menghapus data ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></div></td></tr>
@empty<tr><td colspan="12" class="text-center py-4 muted">Belum ada data.</td></tr>@endforelse
</tbody></table></div><div class="card-body">{{ $items->withQueryString()->links() }}</div></div>
@endsection
