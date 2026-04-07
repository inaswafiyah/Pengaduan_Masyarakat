<div class="modal fade text-left" id="show{{$row->id}}" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel120" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"
        role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title white" id="myModalLabel120">Detail Respon {{ $row->dataKomplen->judul }}
                </h5>
                <button type="button" class="close" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i data-feather="x"></i>
                </button>
            </div>
            <div class="modal-body text-center">
                <label class="mb-3">Tanggal Respon</label>
               <p style="font-family: monospace; font-weight 500; font-size: 20px;"><?php

               use Carbon\Carbon;

               if($row->created_at){
                $date = Carbon::parse($row->created_at);
                echo $date->isoFormat('D MMMM Y');
               } else {
                echo '';
               }
               ?>
               </p>
                <span style="font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 16px;">{{ $row->response }}</span>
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