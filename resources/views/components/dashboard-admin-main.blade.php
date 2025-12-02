<div class="h-full items-center w-auto flex gap-[119px]">
    @include('components.logo-full')
    <div class="flex flex-col items-center">
        
        <h1 class="font-sans font-bold text-[36px] mb-8 text-[#1A0033] text-center tracking-[0.09em]">
            SELAMAT DATANG, {{ $userName ?? 'ADMIN' }}!
        </h1>
        
        <div class="grid grid-cols-2 gap-[36px]">
            
            @include('components.dashboard-card', ['number' => $stats['dosen'], 'label' => 'DOSEN'])
            @include('components.dashboard-card', ['number' => $stats['mahasiswa'], 'label' => 'MAHASISWA'])
            
            @include('components.dashboard-card', ['number' => $stats['matkul'], 'label' => 'MATA KULIAH'])
            @include('components.dashboard-card', ['number' => $stats['jadwal'], 'label' => 'JADWAL'])
            
        </div>
        
    </div>
</div>