@extends('template.index')

@section('style')
<link rel="stylesheet" href="{{asset('assets/extensions/flatpickr/flatpickr.min.css')}}">
@endsection

@section('main')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Respon Terhadap Keluhan</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Form Respon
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
                            <form action="{{ route('respon.create')}}" method="post">
                                @csrf
                                <div class="form-group">
                                    <input type="hidden" name="complain_id" value="{{ $complain_id }}">
                                </div>

                                <div class="form-group">
                                    <label>Respon Aduan</label>
                                    <textarea class="form-control" rows="6" name="response" required></textarea>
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