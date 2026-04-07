<div class="modal fade text-left" id="show{{$row->id}}" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel120" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"
        role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title white" id="myModalLabel120">Detail Aduan {{ $row->judul }}
                </h5>
                <button type="button" class="close" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i data-feather="x"></i>
                </button>
            </div>
            <div class="modal-body text-center">
                <label class="mb-3">Tanggal Pengaduan</label>
               <p style="font-family: monospace; font-weight 500; font-size: 20px;"><?php

               use Carbon\Carbon;

               if($row->tanggal_aduan){
                $date = Carbon::parse($row->tanggal_aduan);
                echo $date->isoFormat('D MMMM Y');
               } else {
                echo '';
               }
               ?>
               </p>
                <div class="mb-3">
                <img src="{{asset('storage/'.$row->image)}}" alt="image {{$row->judul}}" class="img-fluid w-25">
                </div>
                <span>{{ $row->keterangan }}</span>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-secondary"
                    data-bs-dismiss="modal">
                    <i class="bx bx-x d-block d-sm-none"></i>
                    <span class="d-none d-sm-block">Close</span>
                </button>
            </div>
        </div>
    </div>
</div>