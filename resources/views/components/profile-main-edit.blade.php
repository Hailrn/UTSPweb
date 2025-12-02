<div class="h-full items-center w-auto flex flex-col relative">
    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 opacity-20 z-[-1]">
        @include('components.logo-full')
    </div>
    <div class="flex h-[147px] items-center justify-center font-sans font-bold text-[#1A0033] text-[36px]">
        <span>
            EDIT PROFILE
        </span>
    </div>
    
    <form action="{{ route('profile.update') }}" method="POST">
        @csrf
        <div>
            @include('components.profile-card-edit', ['profil' => $profil])
        </div>
        
        <div class="flex justify-center mt-8">
            <button type="submit" 
                    class="w-[354px] h-[34px] bg-[#6F4B93] rounded-xl 
                           flex items-center justify-center cursor-pointer 
                           hover:bg-purple-700 transition duration-300">
                <span class="font-sans text-[16px] tracking-[0.09em] text-[#E2DDE7] font-semibold flex items-center">
                    Simpan Perubahan
                </span>
            </button>
        </div>
    </form>
</div>