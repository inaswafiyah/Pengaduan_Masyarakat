<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Complains;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplainController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user()->id;
        $komplen = Complains::where('user_id', $user)->get();
        return view('User.Complain.indexComplain', compact('komplen'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = Category::all();
        return view('User.complain.formComplain', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $kata = 'JAY';
        $karakter_code = '081145686';
        $acak = str_shuffle($karakter_code);
        $kode_aduan = substr($kata.$acak, 0, 10); // contoh JAY123456 sampai 10 sesuai kata acak
        $kode_fix = $kode_aduan;


        Complains::create([
            'user_id' => Auth::user()->id,
            'category_id' => $request->category_id,
            'no_aduan' => $kode_fix,
            'judul' => $request->judul,
            'lokasi_aduan' => $request->lokasi_aduan,
            'keterangan' => $request->keterangan,
            'tanggal_aduan' => $request->tanggal_aduan,
            'image' => $request->file('image')->store('img-lokasi'),
        ]);

        return redirect()->route('complain.index')->with('Success', 'Anda Berhasil mengirimkan Aduan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)     {
        $komplen = Complains::findOrFail($id);
        return view('User.Complain.indexComplain', compact('komplen'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $komplain = Complains::findOrFail($id);
        $komplain->delete();
        return redirect()->back()->with('Delete', 'Berhasil Menghapus Aduan');
    }
}
