<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataController extends Controller
{
    function generateData(){
        $mahasiswa = $this->generate_mahasiswa_data(150);
        $dosen = $this->generate_dosen_data(42);
        $matkul = $this->generate_matkul_data(10);
        $jadwal = $this->generate_jadwal_matkul($dosen, $matkul, 12);
        $matkul_mahasiswa = $this->generate_matkul_mahasiswa($mahasiswa, $jadwal);
        $users = $this->generate_user_data($dosen, $mahasiswa);
        $appDataCollection = collect([
            'mahasiswa' => $mahasiswa,
            'dosen' => $dosen,
            'matkul' => $matkul,
            'jadwal' => $jadwal,
            'matkul_mahasiswa' => $matkul_mahasiswa,
            'users' => $users,
        ]);

        return $appDataCollection;
    }

    private function generate_mahasiswa_data($count = 150) {
        $firstNames = ['Adi', 'Budi', 'Citra', 'Dewi', 'Eko', 'Fajar', 'Gita', 'Hadi', 'Intan', 'Joko', 'Kiki', 'Lina', 'Mira', 'Nia', 'Oscar', 'Puspa', 'Rani', 'Santi', 'Taufik', 'Umar', 'Vina', 'Wawan', 'Yuni', 'Zaki'];
        $lastNames = ['Pratama', 'Wijaya', 'Sari', 'Nugraha', 'Putra', 'Rahayu', 'Aji', 'Santoso', 'Permata', 'Darmawan', 'Lestari', 'Utami', 'Febrianto', 'Kusuma', 'Gunawan', 'Susanti'];
        $cities = ['Jakarta', 'Surabaya', 'Bandung', 'Yogyakarta', 'Semarang', 'Medan', 'Makassar', 'Malang', 'Palembang', 'Denpasar'];
        
        $students = [];
        $startYear = 2021;
        
        for ($i = 1; $i <= $count; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            $fullName = $firstName . ' ' . $lastName;

            $nimYear = $startYear + ($i % 3);
            $nimNumber = str_pad($i, 5, '0', STR_PAD_LEFT);
            $nim = $nimYear . '004' . $nimNumber;
            
            $randomTimestamp = mt_rand(strtotime('2000-01-01'), strtotime('2005-12-31'));
            $birthDate = date('Y-m-d', $randomTimestamp);

            $students[] = [
                'nama' => $fullName,
                'nim' => $nim,
                'asal_kota' => $cities[array_rand($cities)],
                'tanggal_lahir' => $birthDate,
            ];
        }
        return $students;
    }

    private function generate_dosen_data($count = 42) {
        $firstNames = ['Agus', 'Bambang', 'Cahyo', 'Dewi', 'Eka', 'Fahmi', 'Gatot', 'Heni', 'Indra', 'Jajang', 'Kartika', 'Lukman', 'Maya', 'Nugroho', 'Pandu', 'Risa', 'Septian', 'Tuti', 'Widi', 'Yusuf'];
        $lastNames = ['Pratama', 'Wijaya', 'Sari', 'Nugraha', 'Putra', 'Rahayu', 'Aji', 'Santoso', 'Permata', 'Darmawan', 'Lestari', 'Utami', 'Febrianto', 'Kusuma', 'Gunawan', 'Susanti'];
        $cities = ['Bandung', 'Yogyakarta', 'Semarang', 'Medan', 'Makassar', 'Malang', 'Jakarta', 'Surabaya', 'Palembang', 'Denpasar'];
        
        $dosen = [];
        $dosen[] = [
                'nama' => "Hailrn",
                'nidn' => "1111111",
                'asal_kota' => "Isekai",
                'tanggal_lahir' => "01-01-1111",
        ];
        
        $startNIDN = 198000;
        
        for ($i = 1; $i <= $count; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            $fullName = 'Dr. ' . $firstName . ' ' . $lastName;

            $birthYear = mt_rand(1980, 1995);
            $nidnNumber = str_pad($i, 2, '0', STR_PAD_LEFT);
            $nidn = '00' . $birthYear . $nidnNumber . '01';

            $randomTimestamp = mt_rand(strtotime($birthYear.'-01-01'), strtotime($birthYear.'-12-31'));
            $birthDate = date('Y-m-d', $randomTimestamp);

            $dosen[] = [
                'nama' => $fullName,
                'nidn' => $nidn,
                'asal_kota' => $cities[array_rand($cities)],
                'tanggal_lahir' => $birthDate,
            ];
        }
        
        return $dosen;
    }

    function generate_matkul_data($count = 10) {
        $matkulList = [
            ['kode_matkul' => 'IF201', 'nama' => 'Pemrograman Web', 'sks' => '3'],
            ['kode_matkul' => 'IF202', 'nama' => 'Basis Data', 'sks' => '4'],
            ['kode_matkul' => 'IF203', 'nama' => 'Struktur Data', 'sks' => '3'],
            ['kode_matkul' => 'IF301', 'nama' => 'Sistem Operasi', 'sks' => '3'],
            ['kode_matkul' => 'IF302', 'nama' => 'Jaringan Komputer', 'sks' => '3'],
            ['kode_matkul' => 'IF401', 'nama' => 'Kecerdasan Buatan', 'sks' => '3'],
            ['kode_matkul' => 'IF402', 'nama' => 'Proyek Perangkat Lunak', 'sks' => '4'],
            ['kode_matkul' => 'KU101', 'nama' => 'Pendidikan Agama', 'sks' => '2'],
            ['kode_matkul' => 'KU102', 'nama' => 'Pancasila & Kewarganegaraan', 'sks' => '2'],
            ['kode_matkul' => 'IF501', 'nama' => 'Keamanan Siber', 'sks' => '3'],
        ];
        
        $matkul = [];
        
        for ($i = 0; $i < $count && $i < count($matkulList); $i++) {
            $matkul[] = $matkulList[$i];
        }
        
        return $matkul;
    }

    function generate_jadwal_matkul(array $dosenList, array $matkulList, $count = 12) {
        $validNidns = array_column($dosenList, 'nidn');
        
        $validMatkulCodes = array_column($matkulList, 'kode_matkul');

        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $startTimes = ['08:00', '10:30', '13:00', '15:30'];
        $duration = 150;

        $jadwals = [];

        for ($i = 1; $i <= $count; $i++) {
            $randomNidn = $validNidns[array_rand($validNidns)];
            $randomMatkulCode = $validMatkulCodes[array_rand($validMatkulCodes)];
            $randomStartTime = $startTimes[array_rand($startTimes)];
            $randomDay = $days[array_rand($days)];

            $jamMulaiTimestamp = strtotime($randomStartTime);
            $jamSelesaiTimestamp = $jamMulaiTimestamp + ($duration * 60);
            $jamSelesai = date('H:i', $jamSelesaiTimestamp);

            $jadwals[] = [
                'jadwal_id' => $i,
                'kode_matkul' => $randomMatkulCode,
                'nidn_dosen' => $randomNidn,
                'hari' => $randomDay,
                'jam_mulai' => $randomStartTime,
                'jam_selesai' => $jamSelesai,
            ];
        }
        
        return $jadwals;
    }

    function generate_matkul_mahasiswa(array $mahasiswaList, array $jadwalList) {
        $validNims = array_column($mahasiswaList, 'nim');
        
        $validJadwalIds = array_column($jadwalList, 'jadwal_id');
        
        if (empty($validJadwalIds)) {
            return [];
        }

        $enrollments = [];
        
        foreach ($validNims as $nim) {
            $numClasses = mt_rand(3, 6); 
            
            $randomJadwalIds = (array) array_rand(array_flip($validJadwalIds), $numClasses);
            
            foreach ($randomJadwalIds as $jadwalId) {
                $enrollments[] = [
                    'nim_mahasiswa' => $nim,
                    'jadwal_id' => $jadwalId,
                ];
            }
        }
        
        return $enrollments;
    }

    function generate_user_data(array $dosenList, array $mahasiswaList) {
        $users = [];

        $users[] = [
            'username' => 'Hailrn',
            'password' => 'admin',
            'role' => 'admin',
            'linked_id' => '1111111',
        ];

        foreach ($dosenList as $dosen) {
            $baseUsername = strtolower(str_replace(' ', '', explode(' ', $dosen['nama'])[0])); 
            $users[] = [
                'username' => $baseUsername . '.' . substr($dosen['nidn'], -4),
                'password' => 'dosen123', 
                'role' => 'dosen',
                'linked_id' => $dosen['nidn'],
            ];
        }

        foreach ($mahasiswaList as $mahasiswa) {
            $baseUsername = strtolower(str_replace(' ', '', explode(' ', $mahasiswa['nama'])[0])); 
            $users[] = [
                'username' => $baseUsername . '.' . substr($mahasiswa['nim'], -4),
                'password' => 'mhs123',
                'role' => 'mahasiswa',
                'linked_id' => $mahasiswa['nim'],
            ];
        }
        
        return $users;
    }
}
