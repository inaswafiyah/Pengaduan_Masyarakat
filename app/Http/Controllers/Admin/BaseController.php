<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complains;
use App\Models\User;
use Illuminate\Http\Request;

class BaseController extends Controller
{
    public function index() {

        $user = User::count();
        $komplen = Complains::count();
        $periksa = Complains::where('status', 'pending')->count();
        $selesai = Complains::where('status', 'resolve')->count();

        return view('template.base', compact('user', 'komplen', 'periksa', 'selesai'));

    }
}