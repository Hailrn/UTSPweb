<div class="w-[1245px] bg-[#1A0033] rounded-[7px] shadow-2xl p-6">
    
    <div class="flex justify-between items-center mb-6">
        
        <div class="relative w-2/3">
            <input 
                type="text" 
                id="search-input-mhs"
                placeholder="Q Search Data..."
                class="w-full bg-purple-900/50 text-[#E2DDE7] rounded-lg py-3 pl-10 pr-4 focus:outline-none focus:ring-2 focus:ring-purple-400 placeholder-gray-400"
            >
        </div>

        <button id="open-modal-btn-mhs" type="button" class="bg-[#6F4B93] text-[#E2DDE7] font-bold py-3 px-6 rounded-lg flex items-center hover:bg-purple-700 transition duration-300">
            <span class="text-xl mr-2">+</span>
            <span class="ml-2 font-sans text-lg">Tambah Data</span>
        </button>
    </div>
    
    <div class="overflow-x-auto rounded-lg">
        <table class="w-full divide-y divide-[#6F4B93] table-fixed"> 
            
            <thead class="bg-[#1A0033] text-[#E2DDE7] text-lg"> 
                <tr>
                    <th class="py-3 px-4 text-left font-semibold w-[28%]">Nama</th> 
                    <th class="py-3 px-4 text-left font-semibold w-[15%]">NIM</th> 
                    <th class="py-3 px-4 text-left font-semibold w-[15%]">Asal Kota</th> 
                    <th class="py-3 px-4 text-left font-semibold w-[22%]">Tanggal Lahir</th> 
                    <th class="py-3 px-4 text-center font-semibold w-[20%]">Aksi</th> 
                </tr>
            </thead>
        
            <tbody id="mhs-table-body" class="divide-y divide-[#6F4B93] text-[#E2DDE7]"> 
            </tbody>
        </table>
    </div>

    <div id="pagination-controls" class="flex justify-between items-center mt-4 px-2">
        
        <span class="font-sans font-medium text-sm text-[#E2DDE7]">
            Halaman 1 dari 5 | Total: 43 data
        </span>
        
        <div class="flex space-x-2">
            
            <button class="bg-[#6F4B93] text-[#E2DDE7] px-4 py-2 rounded-lg font-bold hover:bg-purple-700 disabled:opacity-30 transition duration-150" id="prev-page-mhs">
                Previous
            </button>
            
            <button class="bg-[#6F4B93] text-[#E2DDE7] px-4 py-2 rounded-lg font-bold hover:bg-purple-700 disabled:opacity-30 transition duration-150" id="next-page-mhs">
                Next
            </button>
        </div>
    </div>
</div>