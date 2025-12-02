@extends('main')
@section('title', 'Data Mahasiswa')
@section('content')
<div class="flex h-full">
    <div class="w-full overflow-hidden flex flex-col items-center">
        
        <div class="mt-[104px] self-end absolute left-0 bottom-0 opacity-100">
            @include('components.deko-pola', ['posisi' => 'top-left', 'class' => 'opacity-100'])
        </div>
        
        <div class="absolute right-0 opacity-100">
            @include('components.deko-pola', ['posisi' => 'top-left', 'class' => 'opacity-100 rotate-180'])
        </div>

        <h1 class="font-sans font-black tracking-wider text-[36px] text-[#1A0033] mt-[115px] text-center z-10">
            DATA MAHASISWA
        </h1>

        <div class="mt-4 z-10">
            @include('components.table-mahasiswa', ['mahasiswas' => $mahasiswas ?? []]) 
        </div>

    </div>
</div>

@include('components.modal-tambah-mahasiswa')
@include('components.modal-edit-mahasiswa')

<div id="mahasiswa-data-json" style="display: none;">
    {!! $mahasiswasJson !!}
</div>
@endsection