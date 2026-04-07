<?php
use Carbon\Carbon;
?>


@extends('template.index')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/extensions/simple-datatables/style.css')}}" />

<link rel="stylesheet" href="{{ asset('assets/compiled/css/table-datatable.css')}}" />
<script src="{{ asset('assets/static/js/initTheme.js')}}"></script>

@endsection

@section('main')

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>List Pengaduan Masyarakat</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">List Pengaduan</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            {{-- allert success --}}
            @if(Session::get('Success'))
            <div class="alert alert-success alert-dismissible show fade">
                {{Session::get('Success')}}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            {{-- end alert success --}}

            {{-- allert Delete --}}
            @if(Session::get('Delete'))
            <div class="alert alert-danger alert-dismissible show fade">
                {{Session::get('Delete')}}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            {{-- end alert Delete --}}
            <div class="card-body">
                <div class="card-header">
                    <a href="{{route('index.manage.complain')}}" class="btn btn-outline-secondary">Perlu Diperiksa</a>
                    <a href="{{route('complain.proses')}}" class="btn btn-outline-warning">Pending</a>
                    <a href="{{route('complain.selesai')}}" class="btn btn-outline-success">Selesai</a>
                    <a href="{{route('complain.ditolak')}}" class="btn btn-outline-danger">Tolak</a>
                </div>
                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th width="5%">No.</th>
                            <th width="5%">Nomor Aduan</th>
                            <th>Nama Pengadu</th>
                            <th>Kategori Aduan</th>
                            <th>Judul Aduan</th>
                            <th>Lokasi Aduan</th>
                            <th width="5%">Status Aduan</th>
                            <th>Action</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($komplen as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->no_aduan }}</td>
                            <td>{{ $row->pengadu->name }}</td>
                            <td>{{ $row->kategori->category ?? '' }}</td>
                            <td>{{ $row->judul }}</td>
                            <td>{{ $row->lokasi_aduan }}</td>
                            <td>
                                @if ($row->status === 'pending')
                                <span class="badge bg-light-secondary">Pending</span>
                                @elseif($row->status === 'in_progress')
                                <span class="badge bg-light-warning">Proses</span>
                                @elseif($row->status === 'resolve')
                                <span class="badge bg-light-success">Selesai</span>
                                @elseif($row->status === 'rejected')
                                <span class="badge bg-light-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                <a href="#" class="btn icon btn-success" title="Lihat Detail"><i class="bi bi-balloon-heart" data-bs-toggle="modal"
                                    data-bs-target="#show{{$row->id}}"></i></a>
                                    @include('Admin.Komplen.showKomplen')
                                <a href="#" class="btn icon btn-secondary" title="Lihat Detail"><i class="bi bi-pencil" data-bs-toggle="modal"
                                    data-bs-target="#edit{{ $row->id}}"></i></a>
                                    @include('Admin.Komplen.editKomplen')
                                <a href="#" class="btn icon btn-danger"><i class="bi bi-trash" data-bs-toggle="modal"
                                     data-bs-target="#hapus{{$row->id}}"></i></a>
                            </td>
                            <td>
                                
                                <a href="{{route('respon.tambah', ['complain_id' => $row->id])}}" class="btn icon btn-primary" title="Beri Respon">Respon</a>
                                
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

@endsection

@section('script')
<script src="{{ asset('assets/static/js/components/dark.js')}}"></script>
<script src="{{ asset('assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js')}}"></script>

<script src="{{ asset('assets/compiled/js/app.js')}}"></script>

<script src="{{ asset('assets/extensions/simple-datatables/umd/simple-datatables.js')}}"></script>
<script src="{{ asset('assets/static/js/pages/simple-datatables.js')}}"></script>



@endsection