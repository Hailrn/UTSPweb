<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) {
            return $authCheck;
        }

        $appDataCollection = Session::get('app_data');

        if (!($appDataCollection instanceof Collection)) {
            $appDataCollection = collect($appDataCollection); 
        }

        $stats = [
            'dosen' => collect($appDataCollection['dosen'])->count() ?? 0, 
            'mahasiswa' => collect($appDataCollection['mahasiswa'])->count() ?? 0, 
            'matkul' => collect($appDataCollection['matkul'])->count() ?? 0, 
            'jadwal' => collect($appDataCollection['jadwal'])->count() ?? 0, 
        ];
        
        $currentUser = Session::get('user_details')['username'] ?? 'User';

        return view('dashboard.admin', [
            'stats' => $stats,
            'userName' => strtoupper($currentUser),
        ]);
    }
}