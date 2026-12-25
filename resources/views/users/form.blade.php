@extends('layouts.app')
@section('title',isset($item)?'Edit Pengguna':'Tambah Pengguna')
@section('content')
<div class="page-heading"><div><h1>{{ isset($item)?'Edit Pengguna':'Tambah Pengguna' }}</h1><p>Atur identitas dan hak akses akun.</p></div><a href="{{ route('users.index') }}" class="btn btn-light">Kembali</a></div>
<div class="card"><div class="card-header">Informasi Akun</div><div class="card-body"><form method="POST" action="{{ isset($item)?route('users.update',$item):route('users.store') }}">@csrf @isset($item) @method('PUT') @endisset
<div class="row g-3"><div class="col-md-6"><label class="form-label">Nama Lengkap</label><input name="name" class="form-control" value="{{ old('name',$item->name ?? '') }}" required></div>
<div class="col-md-6"><label class="form-label">Username</label><input name="username" class="form-control" value="{{ old('username',$item->username ?? '') }}" required></div>
<div class="col-md-6"><label class="form-label">Email (opsional)</label><input type="email" name="email" class="form-control" value="{{ old('email',$item->email ?? '') }}"></div>
<div class="col-md-6"><label class="form-label">Role</label><select name="role" class="form-select" required>@foreach($roles as $role)<option value="{{ $role }}" @selected(old('role',$item->role ?? '')==$role)>{{ $role }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Password {{ isset($item)?'(kosongkan jika tidak diubah)':'' }}</label><input type="password" name="password" class="form-control" {{ isset($item)?'':'required' }} minlength="8"></div>
<div class="col-md-6"><label class="form-label">Status</label><select name="is_active" class="form-select"><option value="1" @selected(old('is_active',$item->is_active ?? 1)==1)>Aktif</option><option value="0" @selected(old('is_active',$item->is_active ?? 1)==0)>Nonaktif</option></select></div></div>
<div class="d-flex justify-content-end gap-2 mt-4"><a href="{{ route('users.index') }}" class="btn btn-light">Batal</a><button class="btn btn-primary">Simpan Pengguna</button></div></form></div></div>
@endsection
