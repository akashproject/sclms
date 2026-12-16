<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;

class IndexController extends Controller
{
    public function dashboard()
    {
        return view('administrator.dashboard');
    }
}
