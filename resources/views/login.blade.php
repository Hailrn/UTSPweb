@extends('main')
@section('title', 'Login')
@section('content')
<div class="flex">
    <div class="w-[951px] h-screen flex z-[-2] items-center justify-center relative bg-[#1A0033]">
        @include('components.logo-full-darkmode')
        <div class="absolute left-0 bottom-0 z-[-1]">
            @include('components.deko-pola', ['inverted' => true, 'class' => 'opacity-100'])
        </div>
        <div class="absolute right-0 top-0 z-[-1]">
            @include('components.deko-pola', ['inverted' => true, 'class' => 'opacity-100 rotate-180'])
        </div>
    </div>
    <div class="w-[881px] h-screen flex flex-col items-center">
        <div class="flex justify-center pt-[17px] pb-[17px]">
            <div class="w-[310px] h-[70px]">
                @include('components.bar-navigation', ['logo' => true])
            </div>
        </div>

        <div class="flex justify-center w-full h-[194px] items-center">
            <span class="font-sans font-black tracking-[0.09em] text-[48px] text-[#1A0033]">
                LOGIN PAGE
            </span>
        </div>

        <div class="flex justify-center w-full h-[645px]">
            @include('components.login-form')
        </div>

    </div>
</div>
@endsection