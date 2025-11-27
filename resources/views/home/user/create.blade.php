@extends('layouts.master')
@section('content')
<section class="content">
    <div class="row">
    <div class="col-lg-12">
    <div class="card shadow-lg border-0">
    <div class="card-header d-flex justify-content-between align-items-center bg-dark text-white">
    <h3 class="mb-0">Tambah User</h3>
    <a class="btn btn-primary" href="{{route('user.index')}}">
        <i class="fas fa-arrow-left"></i> kembali
    </a>
</div>
<div class="card-body bg-light">
    <form action="{{route('user.store') }}"method="post" enctype="multipart/form-data">
        @csrf
   <div cllas="mb-3">
    <label class="form-label">Nama User</label>
    <input type="text" class="form-control" name="name" value="{{old('name')}}"/>
     @error('name')
    <div clas="alert alert-danger mt-2">{{ $massage }}</div>
    @enderror
   </div>
   <div cllas="mb-3">
    <label class="form-label">Email</label>
    <input type="email" class="form-control" name="email" value="{{old('email')}}"/>
    <div clas="alert alert-danger mt-2">{{ $massage }}</div>
    @enderror
   </div>
   <div cllas="mb-3">
    <label class="form-label">password</label>
    <input type="text" class="form-control" name="password" value="{{old('password')}}"/>
    @error('password')
    <div clas="alert alert-danger mt-2">{{ $massage }}</div>
    @enderror
   </div>
   <button type="submit" class="btn-btn-succes px-4"><i class="fas fa-check"></i>Simpan</button>
</div>
</form>
</div>
</div>
</div>
</div>
</section>

@endsection
