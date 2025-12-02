@php
    $labelColor = 'text-[#E2DDE7]';
    $inputBgColor = 'bg-[#E2DDE7]';
    $letterSpacing = 'tracking-[0.09em]';
    $labelWidth = 'w-[163px]';
    $inputWidth = 'w-[474px]';
@endphp

<div class="flex items-center">
    
    <div class="{{ $labelWidth }} h-[23px] font-sans text-[20px] {{ $letterSpacing }} {{ $labelColor }}">
        {{ $label ?? 'Label' }}
    </div>

    <div class="w-8 shrink-0"></div>

    <div class="{{ $inputWidth }} h-8 {{ $inputBgColor }} rounded-md p-0.5">
        <p class="font-sans text-lg text-[#1A0033] ml-1">
            {{ $value ?? 'Nilai Data' }}
        </p>
    </div>
</div>