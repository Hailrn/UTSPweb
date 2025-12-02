<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Collection;

class JadwalController extends Controller
{
    function index(Request $request){
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) return $authCheck;

        $appData = Session::get('app_data');
        
        $jadwals = collect($appData['jadwal'] ?? []);
        $matkuls = collect($appData['matkul'] ?? []);
        $dosens = collect($appData['dosen'] ?? []);
        $enrollments = collect($appData['matkul_mahasiswa'] ?? []);

        $jadwalDataTabel = $this->getJadwalTableData($jadwals, $matkuls, $dosens, $enrollments);

        if ($request->query('json') === 'true') {
            return response()->json([
                'status' => 'success',
                'jadwals' => $jadwalDataTabel
            ]);
        }

        return view('table.table-jadwal', [
            'jadwals' => $jadwalDataTabel,
            'jadwalsJson' => json_encode($jadwalDataTabel),
            'matkuls_list' => $matkuls, 
            'dosens_list' => $dosens,
        ]);
    }

    public function deleteJadwal(Request $request)
    {
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $jadwalIdToDelete = $request->input('jadwal_id');
        $appData = Session::get('app_data')->toArray();
        $isJadwalFound = false;
        
        foreach ($appData['jadwal'] as $index => $jadwal) {
            if (strval($jadwal['jadwal_id']) === $jadwalIdToDelete) {
                unset($appData['jadwal'][$index]);
                $isJadwalFound = true;
                break;
            }
        }

        if (!$isJadwalFound) {
            return response()->json(['status' => 'success', 'message' => $jadwalIdToDelete], 404);
        }
        $enrollments = collect($appData['matkul_mahasiswa']);
        $newEnrollments = $enrollments->filter(function ($enrollment) use ($jadwalIdToDelete) {
            return strval($enrollment['jadwal_id']) !== $jadwalIdToDelete;
        })->values()->all();

        $appData['jadwal'] = array_values($appData['jadwal']);
        $appData['matkul_mahasiswa'] = $newEnrollments;
        
        Session::put('app_data', collect($appData)); 

        $jadwals = collect($appData['jadwal'] ?? []);
        $matkuls = collect($appData['matkul'] ?? []);
        $dosens = collect($appData['dosen'] ?? []);
        $enrollments = collect($appData['matkul_mahasiswa'] ?? []);

        $jadwalDataTabel = [];

        foreach ($jadwals as $jadwal) {
            $matkulDetail = $matkuls->firstWhere('kode_matkul', $jadwal['kode_matkul']);
            $dosenDetail = $dosens->firstWhere('nidn', $jadwal['nidn_dosen']);
            $partisipanCount = $enrollments->where('jadwal_id', $jadwal['jadwal_id'])->count();
            $jadwalDataTabel[] = [
                'jadwal_id' => $jadwal['jadwal_id'],
                'nama_matkul' => $matkulDetail['nama'] ?? 'N/A',
                'nama_dosen' => $dosenDetail['nama'] ?? 'Dosen Tidak Ditemukan',
                'waktu' => $jadwal['hari'] . ', ' . $jadwal['jam_mulai'] . ' - ' . $jadwal['jam_selesai'],
                'partisipan_count' => $partisipanCount,
                'original_data' => $jadwal,
            ];
        } 

        return response()->json([
            'status' => 'success',
            'message' => 'Jadwal dan semua enrollment terkait berhasil dihapus.',
            'new_jadwal_data' => $jadwalDataTabel
        ]);
    }

    public function storeJadwal(Request $request)
    {
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }
        $validated = $request->validate([
            'kode_matkul' => 'required|string',
            'nidn_dosen' => 'required|string',
            'hari' => 'required|string',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);

        $appData = Session::get('app_data')->toArray();
       
        $currentJadwals = collect($appData['jadwal']);
        $maxId = $currentJadwals->max('jadwal_id');
        $newJadwalId = $maxId ? $maxId + 1 : 1001;
       
        $newJadwal = [
            'jadwal_id' => $newJadwalId,
            'kode_matkul' => $validated['kode_matkul'],
            'nidn_dosen' => $validated['nidn_dosen'],
            'hari' => $validated['hari'],
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
        ];
       
        $appData['jadwal'][] = $newJadwal;
        Session::put('app_data', collect($appData)); 
       
        $jadwals = collect($appData['jadwal']);
        $matkuls = collect($appData['matkul']);
        $dosens = collect($appData['dosen']);
        $enrollments = collect($appData['matkul_mahasiswa']);
        $jadwalDataTabel = $this->getJadwalTableData($jadwals, $matkuls, $dosens, $enrollments);
       
        return response()->json([
            'status' => 'success',
            'message' => 'Jadwal baru berhasil ditambahkan.',
            'new_jadwal' => $newJadwal,
            'new_jadwal_data' => $jadwalDataTabel,
        ]);
    }

    protected function getJadwalTableData($jadwals, $matkuls, $dosens, $enrollments) {
        $data = [];
        foreach ($jadwals as $jadwal) {
            $matkulDetail = $matkuls->firstWhere('kode_matkul', $jadwal['kode_matkul']);
            $dosenDetail = $dosens->firstWhere('nidn', $jadwal['nidn_dosen']);
            $partisipanCount = $enrollments->where('jadwal_id', $jadwal['jadwal_id'])->count();
            $data[] = [
                'jadwal_id' => $jadwal['jadwal_id'],
                'nama_matkul' => $matkulDetail['nama'] ?? 'N/A',
                'nama_dosen' => $dosenDetail['nama'] ?? 'Dosen Tidak Ditemukan',
                'waktu' => $jadwal['hari'] . ', ' . $jadwal['jam_mulai'] . ' - ' . $jadwal['jam_selesai'],
                'partisipan_count' => $partisipanCount,
                'original_data' => $jadwal,
            ];
        }
        return $data;
    }

    public function fetchDetails(string $jadwal_id)
    {
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }
        
        $appData = Session::get('app_data');
        
        $jadwal = collect($appData['jadwal'])->firstWhere('jadwal_id', intval($jadwal_id));
        
        if (!$jadwal) {
            return response()->json(['status' => 'error', 'message' => 'Data jadwal tidak ditemukan.'], 404);
        }
       
        $matkuls_list = collect($appData['matkul'] ?? []);
        $dosens_list = collect($appData['dosen'] ?? []);
       
        return response()->json([
            'status' => 'success',
            'data' => [
                'jadwal' => $jadwal,
                'matkuls' => $matkuls_list->all(),
                'dosens' => $dosens_list->all(),
            ]
        ]);
    }

    public function updateJadwal(Request $request)
    {
        $authCheck = $this->checkAuthAndRedirect();
        if ($authCheck) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }
       
        $validated = $request->validate([
            'original_jadwal_id' => 'required|integer',
            'kode_matkul' => 'required|string',
            'nidn_dosen' => 'required|string',
            'hari' => 'required|string',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);

        $appData = Session::get('app_data')->toArray(); 
        $originalJadwalId = intval($validated['original_jadwal_id']);
       
        $jadwalUpdated = false;
        foreach ($appData['jadwal'] as $index => $jadwal) {
            if ($jadwal['jadwal_id'] === $originalJadwalId) {
                
               
                $appData['jadwal'][$index] = [
                    'jadwal_id' => $originalJadwalId,
                    'kode_matkul' => $validated['kode_matkul'],
                    'nidn_dosen' => $validated['nidn_dosen'],
                    'hari' => $validated['hari'],
                    'jam_mulai' => $validated['jam_mulai'],
                    'jam_selesai' => $validated['jam_selesai'],
                ];
                $jadwalUpdated = true;
                break;
            }
        }
       
        Session::put('app_data', collect($appData));
       
        $jadwals = collect($appData['jadwal']);
        $matkuls = collect($appData['matkul']);
        $dosens = collect($appData['dosen']);
        $enrollments = collect($appData['matkul_mahasiswa']);
        $jadwalDataTabel = $this->getJadwalTableData($jadwals, $matkuls, $dosens, $enrollments);
       
        return response()->json([
            'status' => 'success',
            'message' => 'Jadwal berhasil diperbarui!',
            'new_jadwal_data' => $jadwalDataTabel
        ]);
    }

    public function fetchPartisipan(string $jadwal_id)
    {
        $appData = Session::get('app_data');
        $jadwalId = intval($jadwal_id);

        $jadwalDetail = collect($this->getJadwalTableData(collect($appData['jadwal']), collect($appData['matkul']), collect($appData['dosen']), collect($appData['matkul_mahasiswa'])))
                        ->firstWhere('jadwal_id', $jadwalId);
       
        $nimsEnrolled = collect($appData['matkul_mahasiswa'])
                        ->where('jadwal_id', $jadwalId)
                        ->pluck('nim_mahasiswa')
                        ->all();
       
        $partisipanDetails = collect($appData['mahasiswa'])
                            ->whereIn('nim', $nimsEnrolled)
                            ->values()
                            ->all();
       
        $allMahasiswa = collect($appData['mahasiswa'])->all();

        if (!$jadwalDetail) {
            return response()->json(['status' => 'error', 'message' => 'Jadwal tidak ditemukan'], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'jadwal' => $jadwalDetail,
                'partisipan' => $partisipanDetails,
                'mahasiswa_all' => $allMahasiswa,
            ]
        ]);
    }

    public function addPartisipan(Request $request)
    {
        $validated = $request->validate([
            'jadwal_id' => 'required|integer',
            'nim_mahasiswa' => 'required|string',
        ]);
        $appData = Session::get('app_data')->toArray();
       
        $isEnrolled = collect($appData['matkul_mahasiswa'])
                        ->where('jadwal_id', $validated['jadwal_id'])
                        ->where('nim_mahasiswa', $validated['nim_mahasiswa'])
                        ->isNotEmpty();
                        
        if ($isEnrolled) {
            return response()->json(['status' => 'error', 'message' => 'Mahasiswa sudah terdaftar di jadwal ini.'], 422);
        }
       
        $appData['matkul_mahasiswa'][] = [
            'nim_mahasiswa' => $validated['nim_mahasiswa'],
            'jadwal_id' => intval($validated['jadwal_id']),
        ];
        
        Session::put('app_data', collect($appData));

        return response()->json([
            'status' => 'success', 
            'jadwal_id' => $validated['jadwal_id']
        ]);
    }

    public function removePartisipan(Request $request)
    {
        $validated = $request->validate([
            'jadwal_id' => 'required|integer',
            'nim_mahasiswa' => 'required|string',
        ]);
        
        $appData = Session::get('app_data')->toArray();
        $jadwalId = intval($validated['jadwal_id']);
        $nimToRemove = $validated['nim_mahasiswa'];
       
        $newEnrollments = collect($appData['matkul_mahasiswa'])
            ->filter(function ($enrollment) use ($jadwalId, $nimToRemove) {
                return !($enrollment['jadwal_id'] === $jadwalId && $enrollment['nim_mahasiswa'] === $nimToRemove);
            })->values()->all();

        $appData['matkul_mahasiswa'] = $newEnrollments;
        Session::put('app_data', collect($appData));
        return response()->json(['status' => 'success']);
    }
}