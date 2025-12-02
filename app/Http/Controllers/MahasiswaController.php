<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Collection;

class MahasiswaController extends Controller
{
    function index(){
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) return $authCheck;

        $appData = Session::get('app_data');
        $mahasiswas = collect($appData['mahasiswa'] ?? [])->all(); 
        
        return view('table.table-mahasiswa', [
            'mahasiswas' => $mahasiswas,
            'mahasiswasJson' => json_encode($mahasiswas)
        ]);
    }

    public function storeMahasiswa(Request $request)
    {
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $appData = Session::get('app_data')->toArray();
        
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|min:10|max:14',
            'asal_kota' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'username' => 'required|string|min:4',
            'password' => 'required|string|min:6',
        ]);

        $isNimUsed = collect($appData['mahasiswa'])->contains('nim', $validated['nim']);
        
        if ($isNimUsed) {
            return response()->json(['status' => 'error', 'message' => 'NIM sudah terdaftar.'], 422);
        }

        $newMahasiswa = [
            'nama' => $validated['nama'],
            'nim' => $validated['nim'],
            'asal_kota' => $validated['asal_kota'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
        ];

        $newUser = [
            'username' => $validated['username'],
            'password' => $validated['password'],
            'role' => 'mahasiswa',
            'linked_id' => $validated['nim'],
        ];
       
        $appData['mahasiswa'][] = $newMahasiswa;
        $appData['users'][] = $newUser;
       
        Session::put('app_data', collect($appData)); 
       
        return response()->json([
            'status' => 'success',
            'message' => 'Mahasiswa berhasil ditambahkan.',
            'new_mahasiswa' => $newMahasiswa,
            'new_mahasiswa_data' => $appData['mahasiswa']
        ]);
    }

    public function deleteMahasiswa(Request $request)
    {
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $nimToDelete = $request->input('nim');
        $appData = Session::get('app_data')->toArray();

        $isFound = false;
       
        foreach ($appData['mahasiswa'] as $index => $mahasiswa) {
            if ($mahasiswa['nim'] === $nimToDelete) {
                unset($appData['mahasiswa'][$index]);
                $isFound = true;
                break;
            }
        }

        if ($isFound) {
            $appData['mahasiswa'] = array_values($appData['mahasiswa']);
            Session::put('app_data', collect($appData)); 
            return response()->json([
                'status' => 'success',
                'message' => 'Mahasiswa berhasil dihapus.',
                'new_mahasiswa_data' => $appData['mahasiswa']
            ]);
        }
        return response()->json(['status' => 'error', 'message' => 'NIM tidak ditemukan.'], 404);
    }

    public function updateMahasiswa(Request $request)
    {
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }
       
        $validated = $request->validate([
            'original_nim' => 'required|string',
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|min:10|max:14',
            'asal_kota' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'username' => 'required|string|min:4',
            'password' => 'required|string|min:6|nullable',
        ]);

        $appData = Session::get('app_data')->toArray(); 
        $originalNidn = $validated['original_nim'];
       
        $isNidnUsed = collect($appData['mahasiswa'])
            ->where('nim', '!=', $originalNidn)
            ->contains('nim', $validated['nim']);

        if ($isNidnUsed) {
            return response()->json([
                'status' => 'error', 
                'message' => 'NIM '.$validated['nim'].' sudah digunakan mahasiswa lain.'
            ], 422);
        }
        
        $mahasiswaUpdated = false;
        foreach ($appData['mahasiswa'] as $index => $mahasiswa) {
            if ($mahasiswa['nim'] === $originalNidn) {
                $appData['mahasiswa'][$index] = array_merge($mahasiswa, [
                    'nama' => $validated['nama'],
                    'nim' => $validated['nim'],
                    'asal_kota' => $validated['asal_kota'],
                    'tanggal_lahir' => $validated['tanggal_lahir'],
                ]);
                $mahasiswaUpdated = true;
                break;
            }
        }
       
        foreach ($appData['users'] as $index => $user) {
            if ($user['linked_id'] === $originalNidn) {
                $userData = [
                    'linked_id' => $validated['nim'],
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
            'message' => 'Mahasiswa berhasil diperbarui!',
            'new_mahasiswa_data' => $appData['mahasiswa']
        ]);
    }
   
    public function fetchDetails(string $nim)
    {
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }
        $appData = Session::get('app_data');
        $mahasiswa = collect($appData['mahasiswa'])->firstWhere('nim', $nim);
        $user = collect($appData['users'])->firstWhere('linked_id', $nim);
        if ($mahasiswa && $user) {
            return response()->json([
                'status' => 'success',
                'data' => [
                    'mahasiswa' => $mahasiswa,
                    'user' => $user,
                ]
            ]);
        }
        return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan.'], 404);
    }
}