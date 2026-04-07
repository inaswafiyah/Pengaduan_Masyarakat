<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complains;
use Illuminate\Http\Request;

class ManageController extends Controller
{
    public function manageCom(){
        $komplen = Complains::where('status', 'pending')->get();
        return view('Admin.komplen.indexKomplen', compact('komplen'));
    }
    public function ComProses(){
        $komplen = Complains::where('status', 'in_progress')->get();
        return view('Admin.komplen.KomplenProses', compact('komplen'));
    }
    public function ComSelesai(){
        $komplen = Complains::where('status', 'resolve')->get();
        return view('Admin.komplen.KomplenSelesai', compact('komplen'));
    }
    public function ComTolak(){
        $komplen = Complains::where('status', 'rejected')->get();
        return view('Admin.komplen.KomplenTolak', compact('komplen'));
    }

    public function manageComUp(Request $request, $id){
        $komplen = Complains::findOrFail($id);  
        $komplen->status = $request->status;
        $komplen->update();

        return redirect()->back()->with('Success', 'Berhasil Mengupdate Status Aduan');
    }
    
    public function manageComShow(Request $request){
        $komplen = Complains::findOrFail($request->id);
        return view('Admin.komplen.indexKomplen');
    }
}
