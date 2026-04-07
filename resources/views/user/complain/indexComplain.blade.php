@extends('template.index')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/extensions/simple-datatables/style.css')}}" />

<link rel="stylesheet" href="{{ asset('assets/compiled/css/table-datatable.css')}}" />
<script src="{{ asset('assets/static/js/initTheme.js')}}"></script>

@endsection


@section('judul', 'Complain Page')

@section('main')

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>List Pengaduan {{ Auth::user()->name }}</h3>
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
            <div class="card-header">
                <a href="{{ route('complain.create')}}" class="btn btn-outline-primary">Tambahkan Keluhan mu, disini !</a>
            </div>
            <div class="card-body">
                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th width="5%">No.</th>
                            <th>Nomor Aduan</th>
                            <th>Kategori Aduan</th>
                            <th>Judul Aduan</th>
                            <th>Lokasi Aduan</th>
                            <th>Tanggal Aduan</th>
                            <th>Status Aduan</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($komplen as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->no_aduan }}</td>
                            <td>{{ $row->kategori->category ?? '' }}</td>
                            <td>{{ $row->judul }}</td>
                            <td>{{ $row->lokasi_aduan }}</td>
                            <td>{{ $row->tanggal_aduan }}</td>
                            <td>
                                @if($row->status === 'pending')
                                <span class="badge bg-light-secondary">pending</span>
                                @elseif($row->status === 'in_progress')
                                <span class="badge bg-light-warning">Proses</span>
                                @elseif($row->status === 'resolve')
                                <span class="badge bg-light-success">Selesai</span>
                                @elseif($row->status === 'rejected')
                                <span class="badge bg-light-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('response.show')}}" class="btn icon btn-light mb-1"><i class="bi bi-check-all"></i></a>
                                <a href="#" class="btn icon btn-success"><i class="bi bi-balloon-heart" data-bs-toggle="modal"
                                        data-bs-target="#show{{$row->id}}"></i></a>
                                        @include('User.Complain.showComplain')
                                <a href="#" class="btn icon btn-danger"><i class="bi bi-trash" data-bs-toggle="modal"
                                        data-bs-target="#hapus{{$row->id}}"></i></a>

                                <!-- Modal Hapus -->
                                <div class="modal fade text-left" id="hapus{{$row->id}}" tabindex="-1" role="dialog"
                                    aria-labelledby="myModalLabel120" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"
                                        role="document">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger">
                                                <h5 class="modal-title white" id="myModalLabel120">Hapus Aduan
                                                </h5>
                                                <button type="button" class="close" data-bs-dismiss="modal"
                                                    aria-label="Close">
                                                    <i data-feather="x"></i>
                                                </button>
                                            </div>
                                            <form action="{{route('complain.destroy', $row->id)}}" method="post">
                                                <div class="modal-body">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="id" value="{{ $row->id }}">
                                                    Yakin, Mau Hapus Data <strong
                                                        style="color: red;">{{$row->judul}}</strong> ?

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light-secondary"
                                                        data-bs-dismiss="modal">
                                                        <i class="bx bx-x d-block d-sm-none"></i>
                                                        <span class="d-none d-sm-block">Close</span>
                                                    </button>
                                                    <button type="submit" class="btn btn-danger ms-1"
                                                        data-bs-dismiss="modal">
                                                        <i class="bx bx-check d-block d-sm-none"></i>
                                                        <span class="d-none d-sm-block">Delete</span>
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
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