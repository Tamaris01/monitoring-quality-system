@extends('layouts.app')
@section('title','Profil Saya')
@section('content')
<div class="page-heading"><div><h1>Profil Saya</h1><p>Perbarui informasi akun dan password.</p></div></div>
<div class="row"><div class="col-lg-8"><div class="card"><div class="card-header">Informasi Profil</div><div class="card-body"><form method="POST" action="{{ route('profile.update') }}">@csrf @method('PUT')
<div class="mb-3"><label class="form-label">Nama</label><input name="name" class="form-control" value="{{ old('name',auth()->user()->name) }}" required></div>
<div class="mb-3"><label class="form-label">Username</label><input name="username" class="form-control" value="{{ old('username',auth()->user()->username) }}" required></div>
<div class="mb-3"><label class="form-label">Password Lama</label><input type="password" name="current_password" class="form-control" autocomplete="current-password"></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Password Baru</label><input type="password" name="password" class="form-control" autocomplete="new-password"></div><div class="col-md-6 mb-3"><label class="form-label">Konfirmasi Password Baru</label><input type="password" name="password_confirmation" class="form-control" autocomplete="new-password"></div></div>
<button class="btn btn-primary">Simpan Perubahan</button></form></div></div></div></div>
@endsection
