@php
    $bgColor = 'bg-[#9F80BE]'; 
    $textColor = 'text-[#1A0033]';
@endphp

<div class="w-[258px] h-[258px] {{ $bgColor }} rounded-[7px] p-4 flex flex-col items-center justify-center text-center shadow-lg">
    
    <p class="font-sans font-extrabold tracking-[0.09em] text-[96px] leading-none mb-3 {{ $textColor }}">
        {{ $number ?? '??' }}
    </p>

    <p class="font-sans font-bold tracking-[0.09em] text-[24px] {{ $textColor }}">
        {{ $label ?? 'LABEL' }}
    </p>
</div>