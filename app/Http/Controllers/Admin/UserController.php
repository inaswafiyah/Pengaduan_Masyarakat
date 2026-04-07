<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
class UserController extends Controller
{
    public function dataUser(){

        $user = User::all();
        return view('Admin.dataUser.index', compact('user'));
    }

    public function createUser(){
        return view('Admin.dataUser.create');
    }

    public function tambahUser(Request $request){

        // dd($request->all()); buat liat dimana errornya
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone' => ['required', 'unique:users'],
            'password' => 'required',
            'nik' => 'required',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg',
        ]);

        $filename = time() . '.' . $request->image->extension();
        $request->image->storeAs('public/users', $filename);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => bcrypt($request->password),
            'nik' => $request->nik,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'image' => $filename,
        ]);

        return redirect()->route('index.user')->with('Success', 'User berhasil ditambahkan');
    }

    public function editUser($id){

        $user = User::findOrFail($id);
        return view('Admin.dataUser.edit', compact('user'));
    }

    public function updateUser(Request $request, $id){
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'password' => 'required',
            'nik' => 'required',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg',
        ]);

        $user = User::findOrFail($id);

        if($request->file('image') == ""){
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => bcrypt($request->password),
                'nik' => $request->nik,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat' => $request->alamat,
            ]);
        }else{
            $image = $request->file('image');
            $namafile = time() . '.' . $image->getClientOriginalExtension();
            $image->move('storage/users', $namafile);

            $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => bcrypt($request->password),
            'nik' => $request->nik,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'image' => $namafile,
            ]);
        }
        return redirect()->route('index.user')->with('Success', 'User berhasil diupdate');
    }

    public function deleteUser(Request $request){
        $user = User::findOrFail($request->id);
        $user->delete();

        return redirect()->route('index.user')->with('Delete', 'User berhasil dihapus');

    }

    public function showUser($id){
        $user = User::findOrFail($id);
        return view('Admin.dataUser.index', compact('user'));
    }
}