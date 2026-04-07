<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class dashboardController extends Controller
{
    public function index() {
        return view('User.dashboardUser');
        
    }

    public function profile(){
        return view('User.Profile.profile');
    }

    public function response(){

        $respon = Response::all();
     
        return view('User.Complain.responComplain', compact('respon'));
    }
}
