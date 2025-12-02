<div id="edit-jadwal-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center">
    <div id="modal-overlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm"></div>

    <div class="relative bg-[#E2DDE7] w-[550px] rounded-lg p-8 shadow-2xl mx-auto z-50">
        <h2 class="text-2xl font-bold text-[#1A0033] mb-6 text-center tracking-wider">
            EDIT DATA JADWAL KULIAH
        </h2>
        
        <form id="form-edit-jadwal" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="original_jadwal_id" id="edit-original-jadwal-id">
            <div class="space-y-4">
                
                <div>
                    <label for="kode_matkul" class="block text-sm font-medium text-gray-700">Mata Kuliah</label>
                    <select name="kode_matkul" id="kode_matkul" required 
                            class="mt-1 block w-full border-b-2 border-gray-400 bg-white p-2 rounded-md text-xl text-[#1A0033]">
                        <option value="">-- Pilih Mata Kuliah --</option>
                        @foreach($matkuls_list as $matkul)
                            <option value="{{ $matkul['kode_matkul'] }}">[{{ $matkul['kode_matkul'] }}] {{ $matkul['nama'] }} ({{ $matkul['sks'] }} SKS)</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label for="nidn_dosen" class="block text-sm font-medium text-gray-700">Dosen Pengampu</label>
                    <select name="nidn_dosen" id="nidn_dosen" required 
                            class="mt-1 block w-full border-b-2 border-gray-400 bg-white p-2 rounded-md text-xl text-[#1A0033]">
                        <option value="">-- Pilih Dosen --</option>
                        @foreach($dosens_list as $dosen)
                            <option value="{{ $dosen['nidn'] }}">{{ $dosen['nama'] }} (NIDN: {{ $dosen['nidn'] }})</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label for="hari" class="block text-sm font-medium text-gray-700">Hari</label>
                    <select name="hari" id="hari" required 
                            class="mt-1 block w-full border-b-2 border-gray-400 bg-white p-2 rounded-md text-xl text-[#1A0033]">
                        <option value="">-- Pilih Hari --</option>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                    </select>
                </div>
                
                <div class="flex space-x-4">
                    <div class="w-1/2">
                        <label for="jam_mulai" class="block text-sm font-medium text-gray-700">Jam Mulai</label>
                        <input type="time" name="jam_mulai" id="jam_mulai" required 
                               class="mt-1 block w-full border-b-2 border-gray-400 bg-white p-2 rounded-md text-xl text-[#1A0033]">
                    </div>
                    <div class="w-1/2">
                        <label for="jam_selesai" class="block text-sm font-medium text-gray-700">Jam Selesai</label>
                        <input type="time" name="jam_selesai" id="jam_selesai" required 
                               class="mt-1 block w-full border-b-2 border-gray-400 bg-white p-2 rounded-md text-xl text-[#1A0033]">
                    </div>
                </div>

            </div>
            
            <div class="mt-8 flex justify-end space-x-3">
                <button type="button" id="close-edit-modal-btn-jadwal" class="bg-gray-400 text-white font-bold py-2 px-4 rounded-lg hover:bg-gray-500 transition duration-300">
                    Batal
                </button>
                <button type="submit" class="bg-[#6F4B93] text-white font-bold py-2 px-4 rounded-lg hover:bg-purple-700 transition duration-300">
                    Tambah Jadwal
                </button>
            </div>
        </form>

    </div>
</div>