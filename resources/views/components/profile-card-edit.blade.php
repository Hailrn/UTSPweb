@php
    $userName = $profil['nama'] ?? 'Jhon Doe';
    $userRole = $profil['role'] ?? 'Admin';
    $userPhoto = $profil['foto'] ?? null;
    $pencilIcon = '<svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path></svg>';
    $letterSpacing = 'tracking-[0.09em]';
    
    $idLabel = $profil['role'] === 'mahasiswa' ? 'NIM' : 'NIDN';
    $idValue = $profil['role'] === 'mahasiswa' ? ($profil['nim'] ?? 'NIM Default') : ($profil['nidn'] ?? 'NIDN Default');
@endphp

<div class="grid grid-cols-[486px_1fr] gap-[43px]">
    
    <div class="w-[486px] h-[638px] bg-[#1A0033] rounded-2xl shadow-2xl flex flex-col items-center">
        <h2 class="font-sans font-bold text-[36px] {{ $letterSpacing }} text-[#E2DDE7] mt-[30px]">
            {{ $userName }}
        </h2>

        <div class="w-[354px] h-[354px] overflow-hidden rounded-xl mt-[26px]">
            @if ($userPhoto)
                <img src="{{ $userPhoto }}" alt="Foto Profil" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full bg-[#E2DDE7] flex items-center justify-center text-gray-500">
                    No Photo
                </div>
            @endif
        </div>

        <p class="font-sans text-[20px] {{ $letterSpacing }} text-[#E2DDE7] mt-[34px] font-semibold">
            {{ $userRole }}
        </p>
        
        <a href="{{ route('profile') }}" class="w-[354px] h-[34px] bg-gray-500 rounded-xl mt-[34px] 
                       flex items-center justify-center cursor-pointer
                       hover:bg-gray-700 transition duration-300">
            <span class="font-sans text-[16px] {{ $letterSpacing }} text-[#E2DDE7] font-semibold flex items-center">
                Batal Edit
            </span>
        </a>

    </div>

    <div class="flex flex-col">
        
        <div class="w-[733px] h-[366px] bg-[#1A0033] rounded-2xl shadow-2xl mb-[43px]">
            
            <div class="w-full h-[92px] flex items-center justify-center border-b border-gray-700">
                <h3 class="font-sans font-bold text-[24px] {{ $letterSpacing }} text-[#E2DDE7]">
                    Data Diri
                </h3>
            </div>

            <div class="p-8 space-y-6"> 
                @include('components.profile-input-edit', ['label' => 'Nama', 'value' => $userName, 'name' => 'nama'])
                @include('components.profile-input-edit', ['label' => $idLabel, 'value' => $idValue, 'name' => strtolower($idLabel), 'readonly' => true])
                @include('components.profile-input-edit', ['label' => 'Asal Kota', 'value' => $profil['asal_kota'] ?? 'Jakarta', 'name' => 'asal_kota'])
                @include('components.profile-input-edit', ['label' => 'Tanggal Lahir', 'value' => $profil['tgl_lahir'] ?? '01 Januari 1990', 'name' => 'tgl_lahir'])
            </div>
        </div>

        <div class="w-[733px] h-[229px] bg-[#1A0033] rounded-[7px] shadow-2xl">
            
            <div class="w-full h-[92px] flex items-center justify-center border-b border-gray-700">
                <h3 class="font-sans font-bold text-[24px] {{ $letterSpacing }} text-[#E2DDE7]">
                    Data Akun
                </h3>
            </div>

            <div class="p-8 space-y-4">
                @include('components.profile-input-edit', ['label' => 'Username', 'value' => $profil['username'] ?? 'admin', 'name' => 'username', 'readonly' => true])
                @include('components.profile-input-edit', ['label' => 'Role', 'value' => ucfirst($userRole), 'name' => 'role', 'readonly' => true])
            </div>
        </div>
        
    </div>
    
</div>