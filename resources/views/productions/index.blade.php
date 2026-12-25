@extends('layouts.app')
@section('title','Production')
@section('content')
<div class="page-heading"><div><h1>Production</h1><p>Kelola dan pantau data production.</p></div><a href="{{ route('productions.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Data</a></div>
<div class="card">
<div class="card-body border-bottom"><form method="GET" class="row g-2 align-items-end">
<div class="col-md-4"><label class="form-label">Pencarian</label><input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari data..."></div>

<div class="col-auto"><button class="btn btn-primary"><i class="bi bi-search me-1"></i> Cari</button><a href="{{ route('productions.index') }}" class="btn btn-light">Reset</a></div></form></div>
<div class="table-responsive"><table class="table table-hover"><thead><tr><th>Tanggal</th><th>Line</th><th>Model</th><th>Shift</th><th>Target</th><th>Actual</th><th>Achievement</th><th>Dibuat</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse($items as $item)<tr><td><td>{{ $item->production_date->format('d/m/Y') }}</td></td><td><td>{{ $item->line->name }}</td></td><td><td class='fw-semibold'>{{ $item->model->name }}</td></td><td><td>{{ $item->shift->name }}</td></td><td><td>{{ number_format($item->target) }}</td></td><td><td>{{ number_format($item->actual) }}</td></td><td><td><span class='badge-soft'>{{ $item->target ? number_format($item->actual / $item->target * 100,1) : 0 }}%</span></td></td><td>{{ $item->created_at?->format('d/m/Y') }}</td><td class="text-end"><div class="d-inline-flex gap-1"><a href="{{ route('productions.edit',$item) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a><form method="POST" action="{{ route('productions.destroy',$item) }}" onsubmit="return confirm('Yakin ingin menghapus data ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></div></td></tr>
@empty<tr><td colspan="9" class="text-center py-4 muted">Belum ada data.</td></tr>@endforelse
</tbody></table></div><div class="card-body">{{ $items->withQueryString()->links() }}</div></div>
@endsection
