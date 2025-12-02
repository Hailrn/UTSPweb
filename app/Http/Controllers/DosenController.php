<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class DosenController extends Controller
{
    function index(){
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) {
            return $authCheck;
        }
        $appData = Session::get('app_data');
        $dosens = collect($appData['dosen'] ?? [])->all(); 
        
        return view('table.table-main', [
        'dosens' => $dosens,
        'dosensJson' => json_encode($dosens)
        ]);
    }

    public function deleteDosen(Request $request)
    {
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $nidnToDelete = $request->input('nidn');
        $appData = Session::get('app_data')->toArray();
        $isFound = false;

        foreach ($appData['dosen'] as $index => $dosen) {
            if ($dosen['nidn'] === $nidnToDelete) {
                unset($appData['dosen'][$index]);
                $isFound = true;
                break;
            }
        }

        if ($isFound) {
            $appData['dosen'] = array_values($appData['dosen']);
            Session::put('app_data', collect($appData)); 
            return response()->json([
                'status' => 'success',
                'message' => 'Dosen berhasil dihapus.',
                'new_dosen_data' => $appData['dosen']
            ]);
        }
        return response()->json(['status' => 'error', 'message' => 'NIDN tidak ditemukan.'], 404);
    }

    public function storeDosen(Request $request)
    {
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }
        $appData = Session::get('app_data')->toArray();
       
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nidn' => 'required|string|min:10|max:14',
            'asal_kota' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'username' => 'required|string|min:4',
            'password' => 'required|string|min:6',
        ]);
       
        $isNidnUsed = collect($appData['dosen'])->contains('nidn', $validated['nidn']);
        if ($isNidnUsed) {
            return response()->json(['status' => 'error', 'message' => 'NIDN sudah terdaftar.'], 422);
        }
        $newDosen = [
            'nama' => 'Dr. ' . $validated['nama'],
            'nidn' => $validated['nidn'],
            'asal_kota' => $validated['asal_kota'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
        ];

        $newUser = [
            'username' => $validated['username'],
            'password' => $validated['password'],
            'role' => 'dosen',
            'linked_id' => $validated['nidn'],
        ];

        $appData['dosen'][] = $newDosen;
        $appData['users'][] = $newUser;
        
        Session::put('app_data', collect($appData)); 

        return response()->json([
            'status' => 'success',
            'message' => 'Dosen berhasil ditambahkan.',
            'new_dosen' => $newDosen,
            'new_dosen_data' => $appData['dosen']
        ]);
    }

    public function updateDosen(Request $request)
    {
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }
       
        $validated = $request->validate([
            'original_nidn' => 'required|string',
            'nama' => 'required|string|max:255',
            'nidn' => 'required|string|min:10|max:14',
            'asal_kota' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'username' => 'required|string|min:4',
            'password' => 'required|string|min:6|nullable',
        ]);

        $appData = Session::get('app_data')->toArray(); 
        $originalNidn = $validated['original_nidn'];
       
        $isNidnUsed = collect($appData['dosen'])
            ->where('nidn', '!=', $originalNidn)
            ->contains('nidn', $validated['nidn']);

        if ($isNidnUsed) {
            return response()->json([
                'status' => 'error', 
                'message' => 'NIDN '.$validated['nidn'].' sudah digunakan dosen lain.'
            ], 422);
        }
       
        $dosenUpdated = false;
        foreach ($appData['dosen'] as $index => $dosen) {
            if ($dosen['nidn'] === $originalNidn) {
                $appData['dosen'][$index] = array_merge($dosen, [
                    'nama' => 'Dr. ' . $validated['nama'],
                    'nidn' => $validated['nidn'],
                    'asal_kota' => $validated['asal_kota'],
                    'tanggal_lahir' => $validated['tanggal_lahir'],
                ]);
                $dosenUpdated = true;
                break;
            }
        }
       
        foreach ($appData['users'] as $index => $user) {
            if ($user['linked_id'] === $originalNidn) {
                $userData = [
                    'linked_id' => $validated['nidn'],
                    'username' => $validated['username'],
                ];
                if (!empty($validated['password'])) {
                    $userData['password'] = $validated['password'];
                }
                $appData['users'][$index] = array_merge($user, $userData);
                break;
            }
        }
        Session::put('app_data', collect($appData));
        return response()->json([
            'status' => 'success',
            'message' => 'Dosen berhasil diperbarui!',
            'new_dosen_data' => $appData['dosen']
        ]);
    }

    public function fetchDetails(string $nidn)
    {
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }
        $appData = Session::get('app_data');
        $dosen = collect($appData['dosen'])->firstWhere('nidn', $nidn);
        $user = collect($appData['users'])->firstWhere('linked_id', $nidn);
        if ($dosen && $user) {
            return response()->json([
                'status' => 'success',
                'data' => [
                    'dosen' => $dosen,
                    'user' => $user,
                ]
            ]);
        }
        return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan.'], 404);
    }
}