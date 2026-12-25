@extends('layouts.app')
@section('title','Master NG Description')
@section('content')
<div class="page-heading"><div><h1>Master NG Description</h1><p>Daftar referensi ng description yang digunakan di sistem.</p></div><a href="{{ route('master.ng-descriptions.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah NG Description</a></div>
<div class="card"><div class="card-body border-bottom"><form method="GET" class="row g-2"><div class="col-md-5"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari ng description..."></div><div class="col-auto"><button class="btn btn-primary">Cari</button><a href="{{ route('master.ng-descriptions.index') }}" class="btn btn-light">Reset</a></div></form></div>
<div class="table-responsive"><table class="table table-hover"><thead><tr><th style="width:70px">No</th><th>Deskripsi NG</th><th>Status</th><th>Dibuat</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse($items as $item)<tr><td>{{ $loop->iteration + ($items->currentPage()-1)*$items->perPage() }}</td><td class="fw-semibold">{{ $item->name }}</td><td><span class="badge { $item->is_active ? 'text-bg-success' : 'text-bg-secondary' }">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span></td><td>{{ $item->created_at?->format('d/m/Y') }}</td>
<td class="text-end"><a href="{{ route('master.ng-descriptions.edit',$item) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a><form class="d-inline" method="POST" action="{{ route('master.ng-descriptions.destroy',$item) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr>
@empty<tr><td colspan="5" class="text-center muted py-4">Belum ada data ng description.</td></tr>@endforelse
</tbody></table></div><div class="card-body">{{ $items->withQueryString()->links() }}</div></div>
@endsection
