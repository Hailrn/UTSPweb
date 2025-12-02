<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

class ProfileController extends Controller
{
    public function index()
    {
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) {
            return $authCheck;
        }
        $currentUser = Session::get('user_details');
        $appData = Session::get('app_data');
        $dataKey = $currentUser['role'] === 'mahasiswa' ? 'mahasiswa' : 'dosen';
        $dataIdKey = $currentUser['role'] === 'mahasiswa' ? 'nim' : 'nidn';
        $userData = collect($appData[$dataKey])->firstWhere($dataIdKey, $currentUser['linked_id']);
        $profil = array_merge($currentUser, $userData);
        return view('profile.profile', compact('profil'));
    }

    public function editMode()
    {
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) {
            return $authCheck;
        }

        $currentUser = Session::get('user_details');
        $appData = Session::get('app_data');
        
        $currentUser = Session::get('user_details');
        $appData = Session::get('app_data');
        $dataKey = $currentUser['role'] === 'mahasiswa' ? 'mahasiswa' : 'dosen';
        $dataIdKey = $currentUser['role'] === 'mahasiswa' ? 'nim' : 'nidn';
        $userData = collect($appData[$dataKey])->firstWhere($dataIdKey, $currentUser['linked_id']);
        
        $profil = array_merge($currentUser, $userData);
        
        return view('profile.edit', compact('profil')); 
    }

    public function update(Request $request)
    {
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) {
            return $authCheck;
        }

        $currentUser = Session::get('user_details');
        $appData = Session::get('app_data')->toArray();

        $role = $currentUser['role'];
        $linkedId = $currentUser['linked_id'];
        
        $dataKey = ($role === 'mahasiswa') ? 'mahasiswa' : 'dosen';
        $idKey = ($role === 'mahasiswa') ? 'nim' : 'nidn';

        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'asal_kota' => 'required|string|max:100',
            'tgl_lahir' => 'required|string|max:50',
        ]);

        $isFound = false;
        
        foreach ($appData[$dataKey] as $index => $data) {
            if ($data[$idKey] === $linkedId) {
                $appData[$dataKey][$index] = array_merge($data, $validatedData); 
                $isFound = true;
                break; 
            }
        }
        
        if (!$isFound) {
             return Redirect::route('profile')->withErrors(['update' => 'Gagal memperbarui: Data profil tidak ditemukan.']);
        }

        foreach ($appData['users'] as $index => $user) {
            if ($user['linked_id'] === $linkedId) {
                $appData['users'][$index]['nama'] = $validatedData['nama'];
                break;
            }
        }

        $newUserDetails = Session::get('user_details');
        $newUserDetails = array_merge($newUserDetails, $validatedData);
        Session::put('app_data', collect($appData));
        Session::put('user_details', $newUserDetails);
        return Redirect::route('profile');
    }
}