@extends('template.index')

@section('judul', 'Dashboard User Page')

@section('main')
<div class="page-heading">
    <h3>Dashboard Pengaduan Masyarakat</h3>
</div>
<div class="page-content">
    <section class="row">
        <div class="col-12 col-lg-3">
            <div class="card">
                <div class="card-body py-4 px-4">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-xl">
                            <img src="https://ui-avatars.com/api/?name={{Auth::user()->name}}&background=cf446c" alt="Face 1">
                        </div>
                        <div class="ms-3 name">
                            <h5 class="font-bold">HI, {{Auth::user()->name}} !</h5>
                            <h6 class="text-muted mb-0"></h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection