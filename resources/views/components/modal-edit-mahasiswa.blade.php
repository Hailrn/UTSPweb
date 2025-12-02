<div id="edit-mhs-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center">
    
    <div id="modal-overlay" 
        class="fixed inset-0 bg-black/50 backdrop-blur-sm"
        >
    </div>

    <div class="relative bg-[#E2DDE7] w-[500px] rounded-lg p-8 shadow-2xl mx-auto transform transition-all duration-300 z-50">

        <h2 class="text-2xl font-bold text-[#1A0033] mb-6 text-center tracking-wider">
            EDIT DATA MAHASISWA
        </h2>
        
        <form id="form-edit-mhs" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="original_nim" id="edit-original-nim-mhs">
            <input type="hidden" id="mhs-update-url" value="{{ route('mahasiswa.update') }}">
            <div class="space-y-4">
                
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700">Nama</label>
                    <input type="text" name="nama" id="edit-nama-mhs" required
                           class="mt-1 block w-full border-b-2 border-gray-400 bg-transparent focus:border-purple-600 focus:outline-none text-xl text-[#1A0033] pb-1">
                </div>
                
                <div>
                    <label for="nim" class="block text-sm font-medium text-gray-700">NIM</label>
                    <input type="text" name="nim" id="edit-nim-mhs" required
                           class="mt-1 block w-full border-b-2 border-gray-400 bg-transparent focus:border-purple-600 focus:outline-none text-xl text-[#1A0033] pb-1">
                </div>

                <div>
                    <label for="asal_kota" class="block text-sm font-medium text-gray-700">Asal Kota</label>
                    <input type="text" name="asal_kota" id="edit-asal_kota-mhs" required
                           class="mt-1 block w-full border-b-2 border-gray-400 bg-transparent focus:border-purple-600 focus:outline-none text-xl text-[#1A0033] pb-1">
                </div>
                
                <div>
                    <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" id="edit-tanggal_lahir-mhs" required
                           class="mt-1 block w-full border-b-2 border-gray-400 bg-transparent focus:border-purple-600 focus:outline-none text-xl text-[#1A0033] pb-1">
                </div>
                
                <hr class="border-gray-300 pt-4">

                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700">Username Akun</label>
                    <input type="text" name="username" id="edit-username-mhs" required
                           class="mt-1 block w-full border-b-2 border-gray-400 bg-transparent focus:border-purple-600 focus:outline-none text-xl text-[#1A0033] pb-1">
                </div>
                
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" id="edit-password-mhs" required
                           class="mt-1 block w-full border-b-2 border-gray-400 bg-transparent focus:border-purple-600 focus:outline-none text-xl text-[#1A0033] pb-1">
                </div>
            </div>
            
            <div class="mt-8 flex justify-end space-x-3">
                <button type="button" id="close-edit-modal-btn-mhs" class="bg-gray-400 text-white font-bold py-2 px-4 rounded-lg hover:bg-gray-500 transition duration-300">
                    Batal
                </button>
                <button type="submit" class="bg-[#6F4B93] text-white font-bold py-2 px-4 rounded-lg hover:bg-purple-700 transition duration-300">
                    Ubah
                </button>
            </div>
        </form>

    </div>
</div>