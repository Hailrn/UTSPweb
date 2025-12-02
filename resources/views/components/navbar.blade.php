<nav class="fixed top-0 left-0 w-full z-50 flex items-center justify-center">
    <div class="h-[104px] max-w-[1753px] w-full flex items-center justify-center mx-auto px-4">
        <div class="hidden lg:grid grid-cols-11 gap-4 h-[70px] w-full">
            <div class="col-span-4 h-full flex items-center justify-center">
                @include('components.bar-navigation', ['contents' => ['DOSEN', 'MAHASISWA']])
            </div>
            <div class="col-span-2 h-full flex items-center justify-center">
                @include('components.bar-navigation', ['logo' => true])
            </div>
            <div class="col-span-4 h-full flex items-center justify-center">
                @include('components.bar-navigation', ['contents' => ['MATA KULIAH', 'JADWAL']])
            </div>
            <div class="col-span-1 h-full flex items-center justify-center">
                @include('components.bar-navigation', ['contents' => ['Profil']])
            </div>
        </div>

        <div class="lg:hidden w-full h-[70px] flex items-center justify-between bg-[#1A0033] rounded-full px-6 shadow-2xl shadow-purple-900/50">
            <div class="h-full flex items-center justify-start">
                 @include('components.bar-navigation', ['logo' => true, 'isMobile' => true]) 
            </div>
            <button id="hamburger-btn" class="text-[#E2DDE7] hover:text-white transition duration-200 p-2">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
        </div>
    </div>
</nav>

<div id="mobile-menu" class="hidden lg:hidden fixed top-[104px] w-[95%] bg-[#1A0033] shadow-lg z-40 left-1/2 -translate-x-1/2 rounded-lg">
    <div class="flex flex-col space-y-2 py-4 px-6 text-white text-center">
        <a href="{{ route('data.dosen') }}" class="block py-2 px-4 hover:bg-purple-700 rounded-lg">DOSEN</a>
        <a href="{{ route('mahasiswa') }}" class="block py-2 px-4 hover:bg-purple-700 rounded-lg">MAHASISWA</a>
        <a href="{{ route('matkul') }}" class="block py-2 px-4 hover:bg-purple-700 rounded-lg">MATA KULIAH</a>
        <a href="{{ route('jadwal') }}" class="block py-2 px-4 hover:bg-purple-700 rounded-lg">JADWAL</a>
        <a href="{{ route('profile') }}" class="block py-2 px-4 hover:bg-purple-700 rounded-lg">PROFIL</a>
    </div>
</div>