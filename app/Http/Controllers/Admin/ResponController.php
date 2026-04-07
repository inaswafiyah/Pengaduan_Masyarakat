<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complains;
use App\Models\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResponController extends Controller
{
    public function respon(){
        $respon = Response::all();
        return view('Admin.Respon.indexRespon', compact('respon'));
    }

    public function responTambah($complain_id){
        $komplen = Complains::find($complain_id);
        return view('Admin.Respon.tambahRespon', compact('komplen', 'complain_id'));

    }

    public function responCreate(Request $request){

        $request->validate([
            'response' => 'required',
        ]);

        Response::create([
            'admin_id' => Auth::user()->id,
            'complain_id' => $request->complain_id,
            'response' => $request->response,
        ]);

        return redirect()->route('index.respon')->with('Success', 'Berhasil Memberikan Respon');
    }

    public function responHapus(Request $request){
        $respon = Response::findOrFail($request->id);
        $respon->delete();
        return redirect()->route('index.respon')->with('Delete', 'Berhasil Menghapus Respon');
    }

    public function responLihat(Request $request){
        $respon = Response::findOrFail($request->id);
        return view('Admin.Respon.indexrespon', compact('respon'));
    }

    public function responEdit(Request $request){
        $respon = Response::findOrFail($request->id);
        $respon->response = $request->response;
        $respon->update();
        return redirect()->route('index.respon')->with('Success', 'Berhasil mengubah Respon');
    }

    public function form()
    {
        return view('admin.Respon.tambahRespon');
    }

    public function showForm($complain_id)
{
    return view('admin.Respon.tambahRespon', compact('complain_id'));
}

}
