@extends('template.index')

@section('judul', 'Profile Page')

@section('main')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Profile {{ Auth::user()->name }}</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ Auth::user()->name }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-12 col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-center align-items-center flex-column">
                            <div class="avatar avatar-2x1">
                                <img src="{{ asset('assets/compiled/jpg/2.jpg')}}" alt="Profile">
                            </div>

                            <h3 class="mt-3">{{ Auth::user()->name}}</h3>
                            <p class="text-small">{{ Auth::user()->email}}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <form action="">
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" name="name" class="form-control" id="name" value="{{ Auth::user()->name }}">
                            </div>
                            <div class="form-group">
                                <label for="name">Jenis Kelamin</label>
                                <input type="text" class="form-control" id="jenis_kelamin" disabled value="{{ Auth::user()->jenis_kelamin }}">
                            </div>
                            <div class="form-group">
                                <label for="name">Email</label>
                                <input type="email" name="email" class="form-control" id="name" value="{{ Auth::user()->email }}">
                            </div>
                            <div class="form-group">
                                <label for="name">Phone Number</label>
                                <input type="number" name="phone" class="form-control" id="name" value="{{ Auth::user()->Phone }}">
                            </div>
                            <div class="form-group">
                                <label for="name">Nik</label>
                                <input type="number" name="nik" class="form-control" id="name" value="{{ Auth::user()->nik }}">
                            </div>
                            <div class="form-group">
                                <label>Alamat</label>
                               <textarea class="form-control" name="alamat" rows="5">{{ Auth::user()->alamat }}</textarea>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection