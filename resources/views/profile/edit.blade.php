@extends('main')
@section('title', 'Edit Profile')
@section('content')
<div class="flex h-full">
    <div class="w-full overflow-hidden flex justify-between">
        <div class="mt-[104px] self-end">
            @include('components.deko-pola', ['posisi' => 'top-left', 'class' => 'opacity-100'])
        </div>
        
        <div class="mt-[104px]">
            @include('components.profile-main-edit')
        </div>

        <div>
        @include('components.deko-pola', ['posisi' => 'top-left', 'class' => 'opacity-100 rotate-180'])
        </div>

        <div class="fixed bottom-6 right-6 border-[6px] border-[#1A0033] rounded-full shadow-lg 
        flex items-center justify-center w-[219px] h-[70px] bg-[#E2DDE7] hover:bg-[#1A0033] 
        transition duration-300 text-[20px] font-sans font-bold tracking-[0.09em] text-[#1A0033]
        hover:text-[#E2DDE7]\">
            <a href="{{ route('logout') }}" class="w-full h-full flex items-center justify-center">LOGOUT</a>
        </div>
    </div>
</div>
@endsection