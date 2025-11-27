@extends('layouts.master')
@section('content')
<section class="content">
    <div class="row">
    <div class="col-lg-12">
    <div class="card shadow-lg border-0">
    <div class="card-header d-flex justify-content-between align-items-center bg-dark text-white">
    <h3 class="mb-0">Edit Data User</h3>
    <a class="btn btn-primary" href="{{route('user.index')}}">
        <i class="fas fa-arrow-left"></i> kembali
    </a>
</div>
<div class="card-body bg-light">
    <form action="{{route('user.update',$user->id) }}"method="post" enctype="multipart/form-data">
        @csrf
        @method('POST')
   <div cllas="mb-3">
    <label class="form-label">NamaUser</label>
    <input type="text" class="form-control" name="name" value="{{$user->name}}"/>
     @error('name')
    <div clas="alert alert-danger mt-2">{{ $massage }}</div>
    @enderror
   </div>
   <div cllas="mb-3">
    <label class="form-label">Email</label>
    <input type="email" class="form-control" name="email" value="{{$user->email}}"/>
    @error('email')
    <div clas="alert alert-danger mt-2">{{ $massage }}</div>
    @enderror
   </div>
   <div cllas="mb-3">
    <label class="form-label">password</label>
    <input type="text" class="form-control" name="password" value="{{$user->password}}"/>
    @error('password')
    <div clas="alert alert-danger mt-2">{{ $massage }}</div>
    @enderror
   </div>
   <button type="submit" class="btn-btn-succes px-4"><i class="fas fa-check"></i>Update</button>
</div>
</form>
</div>
</div>
</div>
</div>
</section>

@endsection
