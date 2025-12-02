<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Collection;

class MatkulController extends Controller
{
    function index(){
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) return $authCheck;
        $appData = Session::get('app_data');
        $matkuls = collect($appData['matkul'] ?? [])->all();
        return view('table.table-matkul', [
            'matkuls' => $matkuls,
            'matkulsJson' => json_encode($matkuls)
        ]);
    }
    
    public function storeMatkul(Request $request)
    {
        $appData = Session::get('app_data')->toArray(); 
        $validated = $request->validate([
            'kode_matkul' => 'required|string|min:3|max:10',
            'nama' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:9',
        ]);
       
        $isUsed = collect($appData['matkul'])->contains('kode_matkul', $validated['kode_matkul']);
        if ($isUsed) {
            return response()->json(['status' => 'error', 'message' => 'Kode Mata Kuliah sudah terdaftar.'], 422);
        }
       
        $appData['matkul'][] = $validated;
        Session::put('app_data', collect($appData));
        return response()->json([
            'status' => 'success',
            'message' => 'Mata Kuliah berhasil ditambahkan.',
            'new_matkul_data' => $appData['matkul'],
            'new_matkul' => $validated
        ]);
    }

    public function deleteMatkul(Request $request)
    {
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }
        $kodeToDelete = $request->input('kode_matkul');
        $appData = Session::get('app_data')->toArray();
        $isFound = false;

        foreach ($appData['matkul'] as $index => $matkul) {
            if ($matkul['kode_matkul'] === $kodeToDelete) {
                unset($appData['matkul'][$index]);
                $isFound = true;
                break;
            }
        }

        if ($isFound) {
            $appData['matkul'] = array_values($appData['matkul']);
            Session::put('app_data', collect($appData)); 
            return response()->json([
                'status' => 'success',
                'message' => 'Mahasiswa berhasil dihapus.',
                'new_matkul_data' => $appData['matkul']
            ]);
        }
        return response()->json(['status' => 'error', 'message' => 'NIM tidak ditemukan.'], 404);
    }

    public function updateMatkul(Request $request)
    {
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'original_kode_matkul' => 'required|string|min:3|max:10',
            'kode_matkul' => 'required|string|min:3|max:10',
            'nama' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:9',
        ]);

        $appData = Session::get('app_data')->toArray(); 
        $originalKodeMatkul = $validated['original_kode_matkul'];
        $isKodeMatkulUsed = collect($appData['matkul'])
            ->where('kode_matkul', '!=', $originalKodeMatkul)
            ->contains('kode_matkul', $validated['kode_matkul']);

        if ($isKodeMatkulUsed) {
            return response()->json([
                'status' => 'error', 
                'message' => 'Kode Matkul '.$validated['kode_matkul'].' sudah digunakan mata kuliah lain.'
            ], 422);
        }
       
        $matkulUpdated = false;
        foreach ($appData['matkul'] as $index => $matkul) {
            if ($matkul['kode_matkul'] === $originalKodeMatkul) {
                $appData['matkul'][$index] = array_merge($matkul, [
                    'nama' => $validated['nama'],
                    'kode_matkul' => $validated['kode_matkul'],
                    'sks' => $validated['sks'],
                ]);
                $matkulUpdated = true;
                break;
            }
        }
        Session::put('app_data', collect($appData));
        return response()->json([
            'status' => 'success',
            'message' => 'Mata Kuliah berhasil diperbarui!',
            'new_matkul_data' => $appData['matkul']
        ]);
    }

    public function fetchDetails(string $kode)
    {
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }
        $appData = Session::get('app_data');
        $matkul = collect($appData['matkul'])->firstWhere('kode_matkul', $kode);
        if ($matkul) {
            return response()->json([
                'status' => 'success',
                'data' => [
                    'matkul' => $matkul,
                ]
            ]);
        }
        return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan.'], 404);
    }
}