@extends('template.index')

@section('style')
<link rel="stylesheet" href="{{asset('assets/extensions/flatpickr/flatpickr.min.css')}}">
@endsection

@section('main')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Masukkan Keluhan Tentang Dunia</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Form Input Keluhan
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section id="multiple-column-form">
        <div class="row match-height">
            <div class="col-12">
                <div class="card">
                    <div class="card-context">
                        <div class="card-body">
                            <form action=" {{ route('complain.store')}}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="helperText">Judul Aduan</label>
                                    <input type="text" id="helperText" class="form-control" name="judul" required>
                                    <p><small class="text-muted">Isilah Judul Aduan yang ingin Anda Masukkan</small></p>
                                </div>

                               <div class="form-group">
                                <label>Kategori Aduan</label>
                                <select name="category_id" class="form-select">
                                    <option value="">Pilih Kategori Aduan</option>
                                    @foreach ($kategori as $row)
                                        <option value="{{$row->id}}">{{ $row->category }}</option>
                                    @endforeach
                                </select>
                               </div>

                                <div class="form-group">
                                    <label for="helperText">Lokasi Tempat Aduan</label>
                                    <input type="text" id="helperText" class="form-control" name="lokasi_aduan" required>
                                    <p><small class="text-muted">Isilah Lokasi yang ada Masalahnya</small></p>
                                </div>

                                <div class="from-group">
                                    <label>Image Lokasi Aduan</label>
                                    <input type="file" name="image" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>Tanggal Pengaduan</label>
                                    <input type="date" class="form-control mb-3 flatpickr-no-config" placeholder="Pilih Tanggal Aduan" name="tanggal_aduan" required>
                                </div>

                                <div class="form-group">
                                    <label>Keterangan Terkait Aduan</label>
                                    <textarea class="form-control" name="keterangan" rows="6"></textarea>
                                </div>

                                <div class="col-12 justify-content-end d-flex">
                                    <button type="submit" class="btn btn-secondary mt-3">
                                        Submit
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@section('script')
<script src="{{asset('assets/extensions/flatpickr/flatpickr.min.js')}}"></script>
<script src="{{asset('assets/static/js/pages/date-picker.js')}}"></script>

@endsection