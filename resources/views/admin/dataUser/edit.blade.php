@extends('template.index')

@section('main')

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Form Update Data User</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav
                    aria-label="breadcrumb"
                    class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Form Update Data User
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- // Basic multiple Column Form section start -->
    <section id="multiple-column-form">
        <div class="row match-height">
            <div class="col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="card-body">
                        <form class="form" action="{{route('index.update.user', $user->id)}}" method="post" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-6 col-12">
                                        <div class="form-group mandatory">
                                            <label for="first-name-column" class="form-label">Name</label>
                                            <input type="text" class="form-control"
                                            name="name"
                                            value="{{$user->name}}"
                                            data-parsley-required="true" />
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="company-column" class="form-label">Jenis Kelamin</label>
                                            <fieldset class="form-group">
                                                <select class="form-select" name="jenis_kelamin">
                                                    <option value="{{$user->jenis_kelamin}}">{{$user->jenis_kelamin}}</option>
                                                    <option value="L">Laki-Laki</option>
                                                    <option value="P">Perempuan</option>
                                                </select>
                                            </fieldset>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="form-group mandatory">
                                            <label for="email-id-column" class="form-label">Email</label>
                                            <input type="email" class="form-control"
                                                name="email"
                                                  value="{{$user->email}}"
                                                data-parsley-required="true" />
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="city-column" class="form-label">Phone</label>
                                            <input type="number" class="form-control"
                                                name="phone" 
                                                  value="{{$user->phone}}"
                                                data-parsley-required="true" />
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="country-floating" class="form-label">No. NIK</label>
                                            <input type="number" class="form-control"
                                                name="nik"
                                                  value="{{$user->nik}}"
                                                data-parsley-required="true" />
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="Password-column" class="form-label">Password</label>
                                            <input type="password" class="form-control"
                                                name="password"
                                                  value="{{$user->password}}"
                                                data-parsley-required="true" />
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12 mb-3">
                                        <label class="form-label">Image User</label>
                                        <input type="file" class="form-control" name="image" value="{{ $user->image}}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12 col-md-6 mb-4">
                                        <label class="form-label">Alamat User</label>
                                        <textarea name="alamat" id="editor" value="{{$user->alamat}}">{{$user->alamat}}</textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 d-flex justify-content-end">
                                        <button type="submit" class="btn btn-light-primary me-1 mb-1">
                                            Submit
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- // Basic multiple Column Form section end -->
</div>
@endsection

@section ('script')
<script src="{{ asset('assets/extensions/parsleyjs/parsley.min.js')}}"></script>
<script src="{{ asset('assets/static/js/pages/parsley.js')}}"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/34.2.0/classic/ckeditor.js"></script>
<script src="{{ asset('assets/static/js/pages/ckeditor.js')}}"></script>
@endsection