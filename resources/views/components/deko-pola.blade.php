@php
    $imagePath = asset('images/titik-kotak.png'); 
    if (isset($inverted)) {
        $imagePath = asset('images/titik-kotak-inverted.png'); 
    }
@endphp

<img 
    src="{{ $imagePath }}" 
    alt="Pola Dekorasi Titik" 
    class="{{ $class ?? '' }}" 
    style="user-select: none;"
>