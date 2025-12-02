@php
    $boxBorderColor = '#1A0033';
    $boxShadow = '0px 15px 32px 2px #1A0033';
    $buttonBorderColor = '#1A0033';
    $buttonTextColor = '#1A0033';
@endphp

<div class="w-[477px] h-[477px] bg-[#E2DDE7] rounded-[7px] p-10 flex flex-col items-center justify-center 
      hover:shadow-[0px_15px_32px_2px_#1A0033] transition-shadow duration-400">
    <form action="{{ route('login.post') }}" method="POST" class="w-full flex flex-col items-center justify-around h-80">
        @csrf
        
        <div class="w-[340px]">
            <input 
                type="text" 
                name="username" 
                placeholder="username" 
                class="w-full bg-transparent border-b-2 border-solid border-[{{ $boxBorderColor }}]
                       focus:border-b-purple-500 focus:outline-none 
                       font-sans text-xl placeholder-gray-500 text-[#1A0033] pb-2"
            >
        </div>

        <div class="w-[340px]">
            <input 
                type="password" 
                name="password" 
                placeholder="password" 
                class="w-full bg-transparent border-0 border-b-2 border-solid border-[{{ $boxBorderColor }}] 
                       focus:border-b-purple-500 focus:outline-none 
                       font-sans text-xl placeholder-gray-500 text-[#1A0033] pb-2"
            >
        </div>
        
        <button 
            type="submit" 
            class="w-[219px] h-[70px] bg-transparent rounded-[55px] border-4 border-solid border-[{{ $buttonBorderColor }}]
                   font-sans font-bold text-[20px] tracking-[0.09em] text-{{ $buttonTextColor }} 
                   hover:bg-[#1A0033] hover:text-white transition duration-300 cursor-pointer"
        >
            LOGIN
        </button>
    </form>
</div>