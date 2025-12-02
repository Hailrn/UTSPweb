<div id="tambah-matkul-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center">
    
    <div id="modal-overlay" 
        class="fixed inset-0 bg-black/50 backdrop-blur-sm"
        >
    </div>

    <div class="relative bg-[#E2DDE7] w-[500px] rounded-lg p-8 shadow-2xl mx-auto transform transition-all duration-300 z-50">

        <h2 class="text-2xl font-bold text-[#1A0033] mb-6 text-center tracking-wider">
            TAMBAH DATA MATA KULIAH
        </h2>
        
        <form id="form-tambah-matkul" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700">Nama Matkul</label>
                    <input type="text" name="nama" id="nama" required
                           class="mt-1 block w-full border-b-2 border-gray-400 bg-transparent focus:border-purple-600 focus:outline-none text-xl text-[#1A0033] pb-1">
                </div>
                
                <div>
                    <label for="kode_matkul" class="block text-sm font-medium text-gray-700">Kode Matkul</label>
                    <input type="text" name="kode_matkul" id="kode_matkul" required
                           class="mt-1 block w-full border-b-2 border-gray-400 bg-transparent focus:border-purple-600 focus:outline-none text-xl text-[#1A0033] pb-1">
                </div>

                <div>
                    <label for="sks" class="block text-sm font-medium text-gray-700">SKS</label>
                    <input type="text" name="sks" id="sks" required
                           class="mt-1 block w-full border-b-2 border-gray-400 bg-transparent focus:border-purple-600 focus:outline-none text-xl text-[#1A0033] pb-1">
                </div>
            </div>
            
            <div class="mt-8 flex justify-end space-x-3">
                <button type="button" id="close-modal-btn-matkul" class="bg-gray-400 text-white font-bold py-2 px-4 rounded-lg hover:bg-gray-500 transition duration-300">
                    Batal
                </button>
                <button type="submit" class="bg-[#6F4B93] text-white font-bold py-2 px-4 rounded-lg hover:bg-purple-700 transition duration-300">
                    Tambah
                </button>
            </div>
        </form>

    </div>
</div>