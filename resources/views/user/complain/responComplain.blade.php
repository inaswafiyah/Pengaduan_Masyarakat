<?php 
use Carbon\Carbon;
?>

@extends('template.index')

@section('judul', 'Response Page')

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
                <h3>Respon Terhadap Komplen</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Response</li>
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
                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th width="5%">No.</th>
                            <th>Nama Perespon</th>
                            <th>Judul Aduan</th>
                            <th>Tanggal Respon</th>
                            <th>Response</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($respon as $row)
                        <tr>
                            <td>{{$loop->iteration}}</td>
                            <td>{{$row->namaAdmin->name}}</td>
                            <td>{{$row->dataKomplen->judul}}</td>
                            <td>
                                <?php

               

                           if($row->created_at){
                           $date = Carbon::parse($row->tanggal_aduan);
                           echo $date->isoFormat('D MMMM Y');
                           } else {
                           echo '';
                           }
                           ?>
                            </td>
                            <td>
                                <a href="" class="btn icon btn-primary" data-bs-toggle="modal"data-bs-target="#show{{$row->id}}">Lihat Response</i></a>
                                
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>


<!-- Modal Hapus -->
<div class="modal fade text-left" id="show{{ $row->id }}" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel120" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"
        role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title white" id="myModalLabel120">Respon Terhadap {{ $row->dataKomplen->judul}}
                </h5>
                <button type="button" class="close" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i data-feather="x"></i>
                </button>
            </div>
            <form action="" method="post">
                <div class="modal-body">
                    @csrf
                    <input type="text" disabled value="{{ $row->response }}" class="form-control">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-secondary"
                        data-bs-dismiss="modal">
                        <i class="bx bx-x d-block d-sm-none"></i>
                        <span class="d-none d-sm-block">Close</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- End Modal Hapus --}}
@endsection

@section('script')
<script src="{{ asset('assets/static/js/components/dark.js')}}"></script>
<script src="{{ asset('assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js')}}"></script>

<script src="{{ asset('assets/compiled/js/app.js')}}"></script>

<script src="{{ asset('assets/extensions/simple-datatables/umd/simple-datatables.js')}}"></script>
<script src="{{ asset('assets/static/js/pages/simple-datatables.js')}}"></script>



@endsection