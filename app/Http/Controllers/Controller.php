<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
    protected function checkAuthAndRedirect()
    {
        $userDetails = Session::get('user_details');

        if (!Session::get('logged_in') && 
            !Session::has('user_details') && 
            ($userDetails['role'] ?? null) !== 'admin') 
        {
            Session::forget(['logged_in', 'user_details']);
            return Redirect::route('login')->withErrors(['session' => 'Akses ditolak! Hanya pengguna Admin yang diizinkan saat ini!']);
        }
        return null; 
    }
}
