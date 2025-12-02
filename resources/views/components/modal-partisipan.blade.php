<div id="partisipan-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center">
    <div id="modal-overlay-partisipan" class="fixed inset-0 bg-black/50 backdrop-blur-sm"></div>

    <div class="relative bg-[#E2DDE7] w-[700px] max-h-[80vh] rounded-lg p-8 shadow-2xl mx-auto z-50 flex flex-col">
        <h2 class="text-2xl font-bold text-[#1A0033] mb-4 text-center tracking-wider">
            DETAIL & PARTISIPAN JADWAL
        </h2>

        <div id="detail-jadwal-info" class="mb-6 p-4 bg-purple-100 rounded-lg text-[#1A0033]">
            <p><strong>Mata Kuliah:</strong> <span id="detail-matkul">-</span></p>
            <p><strong>Dosen:</strong> <span id="detail-dosen">-</span></p>
            <p><strong>Waktu:</strong> <span id="detail-waktu">-</span></p>
            <p><strong>ID Jadwal:</strong> <span id="detail-jadwal-id">-</span></p>
            <p><strong>Jumlah Partisipan Saat Ini:</strong> <span id="current-partisipan-count" class="font-bold">0</span></p>
        </div>

        <h3 class="text-xl font-semibold text-[#1A0033] mb-2">Daftar Mahasiswa</h3>
        <div id="partisipan-list" class="grow overflow-y-auto border border-gray-300 rounded-lg p-4 bg-white mb-4">
            <p class="text-gray-500">Memuat data...</p>
        </div>

        <div class="mt-4 border-t border-gray-300 pt-4">
             <h4 class="text-lg font-semibold text-[#1A0033] mb-2">Tambah Partisipan</h4>
             <form id="form-tambah-partisipan" class="flex space-x-2">
                @csrf
                 <input type="hidden" id="add-partisipan-jadwal-id" name="jadwal_id">
                 <select name="nim_mahasiswa" id="select-mahasiswa" required class="grow border border-gray-300 rounded-md p-2 text-[#1A0033]">
                     <option value="">-- Pilih Mahasiswa --</option>
                 </select>
                 <button type="submit" class="bg-[#6F4B93] text-white px-4 py-2 rounded-lg hover:bg-purple-700">Tambah</button>
             </form>
        </div>


        <div class="mt-6 text-right">
            <button type="button" id="close-partisipan-modal-btn" class="bg-gray-400 text-white font-bold py-2 px-4 rounded-lg hover:bg-gray-500">
                Tutup
            </button>
        </div>
    </div>
</div>