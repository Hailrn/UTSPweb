<?php 
    if ($content == "DOSEN") {
        $link = 'data.dosen';
    } elseif ($content == "MAHASISWA") {
        $link = 'mahasiswa';
    } elseif ($content == "MATA KULIAH") {
        $link = 'matkul';
    } elseif ($content == "JADWAL") {
        $link = 'jadwal';
    } else {
        $link = 'dashboard';
    }
?>

@if ($isIcon)
    <a href="/profile" class="flex items-center justify-center p-2 text-center text-[#E2DDE7] hover:text-white hover:bg-purple-700 rounded-full h-full w-full transition duration-200">
        <svg width="42" height="42" viewBox="0 0 42 42" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M20.9998 0.166748C9.49984 0.166748 0.166504 9.50008 0.166504 21.0001C0.166504 32.5001 9.49984 41.8334 20.9998 41.8334C32.4998 41.8334 41.8332 32.5001 41.8332 21.0001C41.8332 9.50008 32.4998 0.166748 20.9998 0.166748ZM20.9998 8.50008C25.0207 8.50008 28.2915 11.7709 28.2915 15.7917C28.2915 19.8126 25.0207 23.0834 20.9998 23.0834C16.979 23.0834 13.7082 19.8126 13.7082 15.7917C13.7082 11.7709 16.979 8.50008 20.9998 8.50008ZM20.9998 37.6667C16.7707 37.6667 11.7707 35.9584 8.20817 31.6667C11.8578 28.8047 16.3618 27.2493 20.9998 27.2493C25.6378 27.2493 30.1419 28.8047 33.7915 31.6667C30.229 35.9584 25.229 37.6667 20.9998 37.6667Z" fill="#E2DDE7"/>
        </svg>
    </a>
@else
    <a href="{{ route($link) ?? '#' }}" class="flex items-center justify-center px-4 py-2 text-center font-sans font-bold text-xl text-[#E2DDE7] hover:text-white hover:bg-purple-700 rounded-full transition duration-200 whitespace-nowrap h-full w-full">
        {{ $content }}
    </a>
@endif