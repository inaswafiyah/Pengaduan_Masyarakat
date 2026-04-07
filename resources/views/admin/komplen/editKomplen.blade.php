<!-- Modal Hapus -->
<div class="modal fade text-left" id="edit{{ $row->id}}" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel120" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"
        role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title white" id="myModalLabel120">Update Status Pengaduan
                </h5>
                <button type="button" class="close" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i data-feather="x"></i>
                </button>
            </div>
            <form action="{{ route('manage.complain.update', $row->id)}}" method="post">
                <div class="modal-body">
                    @csrf
                    @method('PUT')
                    <label class="form-label">Update Status Pengaduan</label>
                    <input type="hidden" name="id" value="{{ $row->id}}" class="form-control">
                    <select name="status" class="form-control">
                        <option value="{{ $row->status}}">{{ $row->status}}</option>
                        <option value="pending">Pending</option>
                        <option value="in_progress">Dalam Proses</option>
                        <option value="resolve">Selesai</option>
                        <option value="rejected">Tolak</option>
                    </select>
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
                        <span class="d-none d-sm-block">Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- End Modal Hapus --}}