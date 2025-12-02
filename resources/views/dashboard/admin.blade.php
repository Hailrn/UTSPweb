@extends('main')
@section('content')
<div class="flex h-full">
    <div class="w-full overflow-hidden flex justify-between">
        <div class="mt-[104px] self-end">
            @include('components.deko-pola', ['posisi' => 'top-left', 'class' => 'opacity-100'])
        </div>
        
        <div class="mt-[104px]">
            @include('components.dashboard-admin-main')
        </div>

        <div class="">
        @include('components.deko-pola', ['posisi' => 'top-left', 'class' => 'opacity-100 rotate-180'])
        </div>
    </div>
</div>
@endsection