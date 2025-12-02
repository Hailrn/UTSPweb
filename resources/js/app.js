import $ from 'jquery';
window.$ = window.jQuery = $;


const itemsPerPage = 10;
let currentPage = 1;
let totalPages = 0;

$(document).ready(function() {
    $('#hamburger-btn').click(function() {
        $('#mobile-menu').slideToggle(300);
    });

    if ($(window).width() < 1024) {
        $('#mobile-menu').hide();
    }
});

// Dosen
window.allDosenData = []; 

window.setDosenData = function(data) {
    window.allDosenData = data;
    totalPages = Math.ceil(window.allDosenData.length / itemsPerPage);
    renderTable();
}

function renderTable(filterKeyword = '') {
    const tableBody = $('#dosen-table-body');
    tableBody.empty();
    
    let filteredData = window.allDosenData.filter(dosen => {
        if (!filterKeyword) return true;
        const keyword = filterKeyword.toLowerCase();
        return dosen.nama.toLowerCase().includes(keyword) || 
               dosen.nidn.includes(keyword) ||
               dosen.asal_kota.toLowerCase().includes(keyword) ||
               dosen.tanggal_lahir.includes(keyword);
    });

    totalPages = Math.ceil(filteredData.length / itemsPerPage);
    const start = (currentPage - 1) * itemsPerPage;
    const end = start + itemsPerPage;
    const paginatedData = filteredData.slice(start, end);

    if (paginatedData.length === 0) {
         tableBody.append('<tr><td colspan="5" class="py-6 text-center text-gray-500">Data tidak ditemukan.</td></tr>');
    } else {
        paginatedData.forEach(dosen => {
            const row = `
                <tr class="hover:bg-purple-900/10 transition duration-150">
                    <td class="py-3 px-4 whitespace-nowrap">${dosen.nama}</td>
                    <td class="py-3 px-4 whitespace-nowrap">${dosen.nidn}</td>
                    <td class="py-3 px-4 whitespace-nowrap">${dosen.asal_kota}</td>
                    <td class="py-3 px-4 whitespace-nowrap">${dosen.tanggal_lahir}</td>
                    <td class="py-3 px-4 whitespace-nowrap w-[20%]"> 
                    <div class="flex justify-center space-x-3">
                        <a href="#" 
                        class="text-purple-400 hover:text-purple-300 transition duration-150 edit-btn" 
                        data-nidn="${dosen.nidn}">
                        Edit
                        </a>
                        <a href="#" 
                        class="text-red-400 hover:text-red-300 transition duration-150 delete-btn" 
                        data-nidn="${dosen.nidn}"> 
                        Delete
                        </a>
                    </div>
                </td>
            </tr>`;
            tableBody.append(row);
        });
    }

    $('#prev-page').prop('disabled', currentPage === 1);
    $('#next-page').prop('disabled', currentPage === totalPages || totalPages === 0);
    $('#pagination-controls span').text(`Halaman ${currentPage} dari ${totalPages} | Total: ${filteredData.length} data`);
}

window.fetchFullDosenData = function(nidn, callback) {
    $.ajax({
        url: '/dosen/fetch-details/' + nidn,
        method: 'GET',
        success: function(response) {
            if (response.status === 'success') {
                callback(response.data);
            } else {
                alert('Gagal mengambil detail user.');
            }
        },
        error: function(xhr) {
                let errors = 'Terjadi kesalahan server.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errors = Object.values(xhr.responseJSON.errors).map(arr => arr.join(' ')).join('\n');
                    
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errors = xhr.responseJSON.message;
                    
                } else if (xhr.status === 500) {
                    errors = 'Internal Server Error (500). Cek log server Laravel.';
                }
                alert('Gagal Menambah Data:\n' + errors);
            }
    });
}

window.deleteDosen = function(nidn) {
    $.ajax({
        url: '/dosen/delete',
        method: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            nidn: nidn
        },
        success: function(response) {
            if (response.status === 'success') {
                alert('Dosen berhasil dihapus!');
                window.allDosenData = response.new_dosen_data;
                renderTable($('#search-input').val());
            } else {
                alert('Gagal menghapus: ' + response.message);
            }
        },
        error: function(xhr) {
            let errors = 'Terjadi kesalahan server.';
            if (xhr.responseJSON && xhr.responseJSON.errors) {
                errors = Object.values(xhr.responseJSON.errors).map(arr => arr.join(' ')).join('\n');
            } else if (xhr.responseJSON && xhr.responseJSON.message) {
                errors = xhr.responseJSON.message;
            } else if (xhr.status === 500) {
                errors = 'Internal Server Error (500). Cek log server Laravel.';
            }
            alert('Gagal Menambah Data:\n' + errors);
        }
    });
}

$(document).ready(function() {
    $('#search-input').on('keyup', function() {
        currentPage = 1;
        renderTable($(this).val());
    });

    $('#prev-page').on('click', function() {
        if (currentPage > 1) {
            currentPage--;
            renderTable($('#search-input').val());
        }
    });

    $('#next-page').on('click', function() {
        if (currentPage < totalPages) {
            currentPage++;
            renderTable($('#search-input').val());
        }
    });

    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();
        const nidnToDelete = $(this).data('nidn');
        
        if (confirm(`Yakin ingin menghapus dosen dengan NIDN ${nidnToDelete}?`)) {
            deleteDosen(nidnToDelete);
        }
    });

    $('#open-modal-btn').on('click', function() {
        $('#tambah-dosen-modal').removeClass('hidden');
        setTimeout(() => { $('#tambah-dosen-modal > .modal-box').addClass('opacity-100').removeClass('opacity-0'); }, 10);
    });

    $('#close-modal-btn').on('click', function() {
        $('#tambah-dosen-modal').addClass('hidden');
        $('#form-tambah-dosen')[0].reset();
    });

    $('#tambah-dosen-modal').on('click', function(e) {
        if (e.target.id === 'tambah-dosen-modal') {
            $('#close-modal-btn').click();
        }
    });

    $('#close-edit-modal-btn').on('click', function() {
        $('#edit-dosen-modal').addClass('hidden');
        $('#form-edit-dosen')[0].reset(); 
    });

    $('#edit-dosen-modal').on('click', function(e) {
        if (e.target.id === 'edit-dosen-modal') {
            $('#close-edit-modal-btn').click();
        }
    });

    $('#form-tambah-dosen').on('submit', function(e) {
        e.preventDefault();
        
        const formData = $(this).serializeArray(); 
        
        $.ajax({
            url: '/dosen/store',
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.status === 'success') {
                    alert('Dosen ' + response.new_dosen.nama + ' berhasil ditambahkan!');
                    window.allDosenData = response.new_dosen_data; 
                    renderTable($('#search-input').val()); 
                    $('#close-modal-btn').click();
                    
                } else {
                    alert('Gagal: ' + response.message);
                }
            },
            error: function(xhr) {
                
                let errors = 'Terjadi kesalahan server.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errors = Object.values(xhr.responseJSON.errors).map(arr => arr.join(' ')).join('\n');
                    
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errors = xhr.responseJSON.message;
                    
                } else if (xhr.status === 500) {
                    errors = 'Internal Server Error (500). Cek log server Laravel.';
                }
                alert('Gagal Menambah Data:\n' + errors);
            }
        });
    });

    $(document).on('click', '.edit-btn', function(e) {
        e.preventDefault();
        const nidnToEdit = $(this).data('nidn');

        fetchFullDosenData(nidnToEdit, function(fullData) {
            $('#edit-original-nidn').val(fullData.dosen.nidn); 
            $('#edit-nama').val(fullData.dosen.nama.replace('Dr. ', ''));
            $('#edit-nidn').val(fullData.dosen.nidn);
            $('#edit-asal_kota').val(fullData.dosen.asal_kota);
            $('#edit-tanggal_lahir').val(fullData.dosen.tanggal_lahir); 
            $('#edit-username').val(fullData.user.username);
            $('#edit-dosen-modal').removeClass('hidden');
        });
    });

    $('#form-edit-dosen').on('submit', function(e) {
        e.preventDefault();
        const formData = $(this).serializeArray();
        
        $.ajax({
            url: $('#dosen-update-url').val(),
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.status === 'success') {
                    alert(response.message);
                    window.allDosenData = response.new_dosen_data;
                    renderTable($('#search-input').val());
                    $('#close-edit-modal-btn').click();
                } else {
                    alert('Gagal: ' + response.message);
                }
            },
            error: function(xhr) {
                let errors = 'Terjadi kesalahan server.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errors = Object.values(xhr.responseJSON.errors).map(arr => arr.join(' ')).join('\n');
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errors = xhr.responseJSON.message;
                } else if (xhr.status === 500) {
                    errors = 'Internal Server Error (500). Cek log server Laravel.';
                }
                alert('Gagal Menambah Data:\n' + errors);
            }
        });
    });
    
    const dosenDataElement = $('#dosen-data-json'); 
    if (dosenDataElement.length) {
        const jsonString = dosenDataElement.text().trim();
        try {
            const data = JSON.parse(jsonString);
            if (typeof setDosenData === 'function') {
                setDosenData(data);
            }
        } catch (e) {
            console.error("Gagal parsing JSON data dosen:", e);
        }
    }
});

// Mahasiswa
window.allMhsData = [];

window.setMhsData = function(data) {
    window.allMhsData = data;
    totalPages = Math.ceil(window.allMhsData.length / itemsPerPage);
    renderTableMhs();
}

function renderTableMhs(filterKeyword = '') {
    const tableBody = $('#mhs-table-body');
    tableBody.empty();
    
    let filteredData = window.allMhsData.filter(mahasiswa => {
        if (!filterKeyword) return true;
        const keyword = filterKeyword.toLowerCase();
        return mahasiswa.nama.toLowerCase().includes(keyword) || 
               mahasiswa.nim.includes(keyword) ||
               mahasiswa.asal_kota.toLowerCase().includes(keyword) ||
               mahasiswa.tanggal_lahir.includes(keyword);
    });

    totalPages = Math.ceil(filteredData.length / itemsPerPage);
    const start = (currentPage - 1) * itemsPerPage;
    const end = start + itemsPerPage;
    const paginatedData = filteredData.slice(start, end);

    if (paginatedData.length === 0) {
         tableBody.append('<tr><td colspan="5" class="py-6 text-center text-gray-500">Data tidak ditemukan.</td></tr>');
    } else {
        paginatedData.forEach(mahasiswa => {
            const row = `
                <tr class="hover:bg-purple-900/10 transition duration-150">
                    <td class="py-3 px-4 whitespace-nowrap">${mahasiswa.nama}</td>
                    <td class="py-3 px-4 whitespace-nowrap">${mahasiswa.nim}</td>
                    <td class="py-3 px-4 whitespace-nowrap">${mahasiswa.asal_kota}</td>
                    <td class="py-3 px-4 whitespace-nowrap">${mahasiswa.tanggal_lahir}</td>
                    <td class="py-3 px-4 whitespace-nowrap w-[20%]"> 
                    <div class="flex justify-center space-x-3">
                        <a href="#" 
                        class="text-purple-400 hover:text-purple-300 transition duration-150 edit-btn-mhs" 
                        data-nim="${mahasiswa.nim}">
                        Edit
                        </a>
                        <a href="#" 
                        class="text-red-400 hover:text-red-300 transition duration-150 delete-btn-mhs" 
                        data-nim="${mahasiswa.nim}"> 
                        Delete
                        </a>
                    </div>
                </td>
            </tr>`;
            tableBody.append(row);
        });
    }

    $('#prev-page-mhs').prop('disabled', currentPage === 1);
    $('#next-page-mhs').prop('disabled', currentPage === totalPages || totalPages === 0);
    $('#pagination-controls span').text(`Halaman ${currentPage} dari ${totalPages} | Total: ${filteredData.length} data`);
}

window.fetchFullMhsData = function(nim, callback) {
    $.ajax({
        url: '/mahasiswa/fetch-details/' + nim,
        method: 'GET',
        success: function(response) {
            if (response.status === 'success') {
                callback(response.data);
            } else {
                alert('Gagal mengambil detail user.');
            }
        },
        error: function(xhr) {
                let errors = 'Terjadi kesalahan server.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errors = Object.values(xhr.responseJSON.errors).map(arr => arr.join(' ')).join('\n');
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errors = xhr.responseJSON.message;
                } else if (xhr.status === 500) {
                    errors = 'Internal Server Error (500). Cek log server Laravel.';
                }
                alert('Gagal Menambah Data:\n' + errors);
            }
    });
}

window.deleteMhs = function(nim) {
    $.ajax({
        url: '/mahasiswa/delete',
        method: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            nim: nim
        },
        success: function(response) {
            if (response.status === 'success') {
                alert('Mahasiswa berhasil dihapus!');
                window.allMhsData = response.new_mahasiswa_data;
                renderTableMhs($('#search-input-mhs').val());
            } else {
                alert('Gagal menghapus: ' + response.message);
            }
        },
        error: function(xhr) {
            let errors = 'Terjadi kesalahan server.';
            if (xhr.responseJSON && xhr.responseJSON.errors) {
                errors = Object.values(xhr.responseJSON.errors).map(arr => arr.join(' ')).join('\n');
            } else if (xhr.responseJSON && xhr.responseJSON.message) {
                errors = xhr.responseJSON.message;
            } else if (xhr.status === 500) {
                errors = 'Internal Server Error (500). Cek log server Laravel.';
            }
            alert('Gagal Menambah Data:\n' + errors);
        }
    });
}

$(document).ready(function() {
    $('#search-input-mhs').on('keyup', function() {
        currentPage = 1;
        renderTableMhs($(this).val());
    });

    $('#prev-page-mhs').on('click', function() {
        if (currentPage > 1) {
            currentPage--;
            renderTableMhs($('#search-input-mhs').val());
        }
    });

    $('#next-page-mhs').on('click', function() {
        if (currentPage < totalPages) {
            currentPage++;
            renderTableMhs($('#search-input-mhs').val());
        }
    });

    $(document).on('click', '.delete-btn-mhs', function(e) {
        e.preventDefault();
        const nimToDelete = $(this).data('nim');
        
        if (confirm(`Yakin ingin menghapus mahasiswa dengan NIM ${nimToDelete}?`)) {
            deleteMhs(nimToDelete);
        }
    });

    $('#open-modal-btn-mhs').on('click', function() {
        $('#tambah-mhs-modal').removeClass('hidden');
        setTimeout(() => { $('#tambah-mhs-modal > .modal-box').addClass('opacity-100').removeClass('opacity-0'); }, 10);
    });

    $('#close-modal-btn-mhs').on('click', function() {
        $('#tambah-mhs-modal').addClass('hidden');
        $('#form-tambah-mhs')[0].reset();
    });

    $('#close-edit-modal-btn-mhs').on('click', function() {
        $('#edit-mhs-modal').addClass('hidden');
        $('#form-edit-mhs')[0].reset(); 
    });

    $('#tambah-mhs-modal').on('click', function(e) {
        if (e.target.id === 'tambah-mhs-modal') {
            $('#close-modal-btn-mhs').click();
        }
    });

    $('#edit-mhs-modal').on('click', function(e) {
        if (e.target.id === 'edit-mhs-modal') {
            $('#close-edit-modal-btn-mhs').click();
        }
    });

    $('#form-tambah-mhs').on('submit', function(e) {
        e.preventDefault();
        const formData = $(this).serializeArray(); 
        $.ajax({
            url: '/mahasiswa/store',
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.status === 'success') {
                    alert('Mahasiswa ' + response.new_mahasiswa.nama + ' berhasil ditambahkan!');
                    window.allMhsData = response.new_mahasiswa_data; 
                    renderTableMhs($('#search-input-mhs').val());
                    $('#close-modal-btn-mhs').click();
                } else {
                    alert('Gagal: ' + response.message);
                }
            },
            error: function(xhr) {
                let errors = 'Terjadi kesalahan server.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errors = Object.values(xhr.responseJSON.errors).map(arr => arr.join(' ')).join('\n');
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errors = xhr.responseJSON.message;
                } else if (xhr.status === 500) {
                    errors = 'Internal Server Error (500). Cek log server Laravel.';
                }
                alert('Gagal Menambah Data:\n' + errors);
            }
        });
    });

    $(document).on('click', '.edit-btn-mhs', function(e) {
        e.preventDefault();
        const nimToEdit = $(this).data('nim');

        fetchFullMhsData(nimToEdit, function(fullData) {
            $('#edit-original-nim-mhs').val(fullData.mahasiswa.nim); 
            $('#edit-nama-mhs').val(fullData.mahasiswa.nama);
            $('#edit-nim-mhs').val(fullData.mahasiswa.nim);
            $('#edit-asal_kota-mhs').val(fullData.mahasiswa.asal_kota);
            $('#edit-tanggal_lahir-mhs').val(fullData.mahasiswa.tanggal_lahir); 
            $('#edit-username-mhs').val(fullData.user.username);
            $('#edit-mhs-modal').removeClass('hidden');
        });
    });

    $('#form-edit-mhs').on('submit', function(e) {
        e.preventDefault();
        const formData = $(this).serializeArray();
        
        $.ajax({
            url: $('#mhs-update-url').val(),
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.status === 'success') {
                    alert(response.message);
                    window.allMhsData = response.new_mahasiswa_data;
                    renderTableMhs($('#search-input-mhs').val());
                    $('#close-edit-modal-btn-mhs').click();
                } else {
                    alert('Gagal: ' + response.message);
                }
            },
            error: function(xhr) {
                let errors = 'Terjadi kesalahan server.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errors = Object.values(xhr.responseJSON.errors).map(arr => arr.join(' ')).join('\n');
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errors = xhr.responseJSON.message;
                } else if (xhr.status === 500) {
                    errors = 'Internal Server Error (500). Cek log server Laravel.';
                }
                alert('Gagal Menambah Data:\n' + errors);
            }
        });
    });

    const mhsDataElement = $('#mahasiswa-data-json'); 
    if (mhsDataElement.length) {
        const jsonString = mhsDataElement.text().trim();
        try {
            const data = JSON.parse(jsonString);
            if (typeof setMhsData === 'function') {
                setMhsData(data);
            }
        } catch (e) {
            console.error("Gagal parsing JSON data Mahasiswa:", e);
        }
    }
});



// MATKUL

window.allMatkulData = [];
window.setMatkulData = function(data) {
    window.allMatkulData = data;
    totalPages = Math.ceil(window.allMatkulData.length / itemsPerPage);
    renderTableMatkul();
}

function renderTableMatkul(filterKeyword = '') {
    const tableBody = $('#matkul-table-body');
    tableBody.empty();
    
    
    let filteredData = window.allMatkulData.filter(matkul => {
        if (!filterKeyword) return true;
        const keyword = filterKeyword.toLowerCase();
        return matkul.nama.toLowerCase().includes(keyword) || 
        matkul.kode_matkul.toLowerCase().includes(keyword) ||
        matkul.sks.includes(keyword);
    });
    

    totalPages = Math.ceil(filteredData.length / itemsPerPage);
    const start = (currentPage - 1) * itemsPerPage;
    const end = start + itemsPerPage;
    const paginatedData = filteredData.slice(start, end);

    if (paginatedData.length === 0) {
        tableBody.append('<tr><td colspan="5" class="py-6 text-center text-gray-500">Data tidak ditemukan.</td></tr>');
    } else {
        paginatedData.forEach(matkul => {
            const row = `
                <tr class="hover:bg-purple-900/10 transition duration-150">
                    <td class="py-3 px-4 whitespace-nowrap">${matkul.kode_matkul}</td>
                    <td class="py-3 px-4 whitespace-nowrap">${matkul.nama}</td>
                    <td class="py-3 px-4 whitespace-nowrap">${matkul.sks}</td>
                    <td class="py-3 px-4 whitespace-nowrap w-[20%]"> 
                    <div class="flex justify-center space-x-3">
                        <a href="#" 
                        class="text-purple-400 hover:text-purple-300 transition duration-150 edit-btn-matkul" 
                        data-kode-matkul="${matkul.kode_matkul}">
                        Edit
                        </a>
                        <a href="#" 
                        class="text-red-400 hover:text-red-300 transition duration-150 delete-btn-matkul" 
                        data-kode-matkul="${matkul.kode_matkul}"> 
                        Delete
                        </a>
                    </div>
                </td>
            </tr>`;
            tableBody.append(row);
        });
    }

    $('#prev-page-matkul').prop('disabled', currentPage === 1);
    $('#next-page-matkul').prop('disabled', currentPage === totalPages || totalPages === 0);
    $('#pagination-controls span').text(`Halaman ${currentPage} dari ${totalPages} | Total: ${filteredData.length} data`);
}

window.fetchFullMatkulData = function(kodeMatkul, callback) {
    $.ajax({
        url: '/matkul/fetch-details/' + kodeMatkul,
        method: 'GET',
        success: function(response) {
            if (response.status === 'success') {
                callback(response.data);
            } else {
                alert('Gagal mengambil detail user.');
            }
        },
        error: function(xhr) {
                let errors = 'Terjadi kesalahan server.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errors = Object.values(xhr.responseJSON.errors).map(arr => arr.join(' ')).join('\n');
                    
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errors = xhr.responseJSON.message;
                    
                } else if (xhr.status === 500) {
                    errors = 'Internal Server Error (500). Cek log server Laravel.';
                }
                alert('Gagal Menambah Data:\n' + errors);
            }
    });
}

window.deleteMatkul = function(kode_matkul) {
    $.ajax({
        url: '/matkul/delete',
        method: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            kode_matkul: kode_matkul
        },
        success: function(response) {
            if (response.status === 'success') {
                alert('Mata Kuliah berhasil dihapus!');
                window.allMatkulData = response.new_matkul_data;
                renderTableMatkul($('#search-input-matkul').val());
            } else {
                alert('Gagal menghapus: ' + response.message);
            }
        },
        error: function(xhr) {
            
            let errors = 'Terjadi kesalahan server.'; 
            if (xhr.responseJSON && xhr.responseJSON.errors) { 
                errors = Object.values(xhr.responseJSON.errors).map(arr => arr.join(' ')).join('\n'); 
            } else if (xhr.responseJSON && xhr.responseJSON.message) { 
                errors = xhr.responseJSON.message; 
            } else if (xhr.status === 500) { 
                errors = 'Internal Server Error (500). Cek log server Laravel.';
            } 
            alert('Gagal Menghapus Data:\n' + errors);
        }
    });
}

$(document).ready(function() {
    $('#search-input-matkul').on('keyup', function() {
        currentPage = 1;
        renderTableMatkul($(this).val());
    });

    $('#prev-page-matkul').on('click', function() {
        if (currentPage > 1) {
            currentPage--;
            renderTableMatkul($('#search-input-matkul').val());
        }
    });

    $('#next-page-matkul').on('click', function() {
        if (currentPage < totalPages) {
            currentPage++;
            renderTableMatkul($('#search-input-matkul').val());
        }
    });

    $(document).on('click', '.delete-btn-matkul', function(e) {
        e.preventDefault();
        const kodeMatkulToDelete = $(this).data('kode-matkul');
        
        if (confirm(`Yakin ingin menghapus Mata Kuliah dengan Kode ${kodeMatkulToDelete}?`)) {
            deleteMatkul(kodeMatkulToDelete);
        }
    });

    $('#open-modal-btn-matkul').on('click', function() {
        $('#tambah-matkul-modal').removeClass('hidden');
        setTimeout(() => { $('#tambah-matkul-modal > .modal-box').addClass('opacity-100').removeClass('opacity-0'); }, 10);
    });

    $('#close-modal-btn-matkul').on('click', function() {
        $('#tambah-matkul-modal').addClass('hidden');
        $('#form-tambah-matkul')[0].reset();
    });

    $('#close-edit-modal-btn-matkul').on('click', function() {
        $('#edit-matkul-modal').addClass('hidden');
        $('#form-edit-matkul')[0].reset(); 
    });

    $('#tambah-matkul-modal').on('click', function(e) {
        if (e.target.id === 'tambah-matkul-modal') {
            $('#close-modal-btn-matkul').click();
        }
    });

    $('#edit-matkul-modal').on('click', function(e) {
        if (e.target.id === 'edit-matkul-modal') {
            $('#close-edit-modal-btn-matkul').click();
        }
    });

    $('#form-tambah-matkul').on('submit', function(e) {
        e.preventDefault();
        const formData = $(this).serializeArray();
        
        $.ajax({
            url: '/matkul/store',
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.status === 'success') {
                    alert('Matkul ' + response.new_matkul.nama + ' berhasil ditambahkan!');
                    
                    window.allMatkulData = response.new_matkul_data; 
                    renderTableMatkul($('#search-input-matkul').val()); 
                    $('#close-modal-btn-matkul').click();
                    
                } else {
                    alert('Gagal: ' + response.message);
                }
            },
            error: function(xhr) {
                
                let errors = 'Terjadi kesalahan server.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errors = Object.values(xhr.responseJSON.errors).map(arr => arr.join(' ')).join('\n');
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errors = xhr.responseJSON.message;
                } else if (xhr.status === 500) {
                    errors = 'Internal Server Error (500). Cek log server Laravel.';
                }
                alert('Gagal Menambah Data:\n' + errors);
            }
        });
    });

    $(document).on('click', '.edit-btn-matkul', function(e) {
        e.preventDefault();
        const kodeToEdit = $(this).data('kode-matkul');
        fetchFullMatkulData(kodeToEdit, function(fullData) {
            $('#edit_original_kode_matkul').val(fullData.matkul.kode_matkul); 
            $('#edit_kode_matkul').val(fullData.matkul.kode_matkul);
            $('#edit_nama_matkul').val(fullData.matkul.nama);   
            $('#edit_sks').val(fullData.matkul.sks);
            $('#edit-matkul-modal').removeClass('hidden');
        });
    });

    $('#form-edit-matkul').on('submit', function(e) {
        e.preventDefault();
        const formData = $(this).serializeArray();
        
        $.ajax({
            url: $('#matkul-update-url').val(),
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.status === 'success') {
                    alert(response.message);
                    window.allMatkulData = response.new_matkul_data;
                    renderTableMatkul($('#search-input-matkul').val());
                    $('#close-edit-modal-btn-matkul').click();
                } else {
                    alert('Gagal: ' + response.message);
                }
            },
            error: function(xhr) {
                let errors = 'Terjadi kesalahan server.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errors = Object.values(xhr.responseJSON.errors).map(arr => arr.join(' ')).join('\n');
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errors = xhr.responseJSON.message;
                } else if (xhr.status === 500) {
                    errors = 'Internal Server Error (500). Cek log server Laravel.';
                }
                alert('Gagal Menambah Data:\n' + errors);
            }
        });
    });

    const matkulDataElement = $('#matkul-data-json'); 
    if (matkulDataElement.length) {
        const jsonString = matkulDataElement.text().trim();
        try {
            const data = JSON.parse(jsonString);
            if (typeof setMatkulData === 'function') {
                setMatkulData(data);
            }
        } catch (e) {
            console.error("Gagal parsing JSON data Mata Kuliah:", e);
        }
    }
});



// Jadwal

window.allJadwalData = [];
window.setJadwalData = function(data) {
    window.allJadwalData = data;
    totalPages = Math.ceil(window.allJadwalData.length / itemsPerPage);
    renderTableJadwal();
}

function renderTableJadwal(filterKeyword = '') {
    const tableBody = $('#jadwal-table-body');
    tableBody.empty();
    
    
    let filteredData = window.allJadwalData.filter(jadwal => {
        if (!filterKeyword) return true;
        const keyword = filterKeyword.toLowerCase();
        return jadwal.nama_matkul.toLowerCase().includes(keyword) ||
               jadwal.nama_dosen.toLowerCase().includes(keyword) ||
               jadwal.waktu.toLowerCase().includes(keyword) ||
               jadwal.jadwal_id.toString().includes(keyword) ||
               jadwal.partisipan_count.toString().includes(keyword);
    });
    

    totalPages = Math.ceil(filteredData.length / itemsPerPage);
    const start = (currentPage - 1) * itemsPerPage;
    const end = start + itemsPerPage;
    const paginatedData = filteredData.slice(start, end);

    if (paginatedData.length === 0) {
        tableBody.append('<tr><td colspan="5" class="py-6 text-center text-gray-500">Data tidak ditemukan.</td></tr>');
    } else {
        paginatedData.forEach(jadwal => {
            const row = `
                <tr>
                    <td class="py-3 px-4 whitespace-nowrap w-[25%]">${jadwal.nama_matkul}</td>
                    <td class="py-3 px-4 whitespace-nowrap w-[25%]">${jadwal.nama_dosen}</td>
                    <td class="py-3 px-4 whitespace-nowrap w-[20%]">${jadwal.waktu}</td>
                    <td class="py-3 px-4 text-center w-[15%]">
                        <a href="#" class="text-blue-400 hover:text-blue-300 underline font-semibold view-partisipan-btn" data-id="${jadwal.jadwal_id}">
                            ${jadwal.partisipan_count}
                        </a>
                    </td>
                    <td class="py-3 px-4 whitespace-nowrap w-[15%]">
                        <div class="flex justify-center space-x-3">
                            <a href="#" class="text-purple-400 edit-btn-jadwal" data-id="${jadwal.jadwal_id}">Edit</a>
                            <a href="#" class="text-red-400 delete-btn-jadwal" data-id="${jadwal.jadwal_id}">Delete</a>
                        </div>
                    </td>
                </tr>`;
            tableBody.append(row);
        });
    }

    $('#prev-page-jadwal').prop('disabled', currentPage === 1);
    $('#next-page-jadwal').prop('disabled', currentPage === totalPages || totalPages === 0);
    $('#pagination-controls span').text(`Halaman ${currentPage} dari ${totalPages} | Total: ${filteredData.length} data`);
}

window.fetchFullJadwalData = function(kodeJadwal, callback) {
    $.ajax({
        url: '/jadwal/fetch-details/' + kodeJadwal,
        method: 'GET',
        success: function(response) {
            if (response.status === 'success') {
                callback(response.data);
            } else {
                alert('Gagal mengambil detail user.');
            }
        },
        error: function(xhr) {
                let errors = 'Terjadi kesalahan server.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errors = Object.values(xhr.responseJSON.errors).map(arr => arr.join(' ')).join('\n');
                    
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errors = xhr.responseJSON.message;
                    
                } else if (xhr.status === 500) {
                    errors = 'Internal Server Error (500). Cek log server Laravel.';
                }
                alert('Gagal Menambah Data:\n' + errors);
            }
    });
}

window.deleteJadwal = function(jadwal_id) {
    $.ajax({
        url: '/jadwal/delete',
        method: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            jadwal_id: jadwal_id
        },
        success: function(response) {
            if (response.status === 'success') {
                alert(response.message);
                window.allJadwalData = response.new_jadwal_data;
                renderTableJadwal($('#search-input-jadwal').val());
            } else {
                alert('Gagal menghapus: ' + response.message);
            }
        },
        error: function(xhr) {
            
            let errors = 'Terjadi kesalahan server.'; 
            if (xhr.responseJSON && xhr.responseJSON.errors) { 
                errors = Object.values(xhr.responseJSON.errors).map(arr => arr.join(' ')).join('\n'); 
            } else if (xhr.responseJSON && xhr.responseJSON.message) { 
                errors = xhr.responseJSON.message; 
            } else if (xhr.status === 500) { 
                errors = 'Internal Server Error (500). Cek log server Laravel.';
            } 
            alert('Gagal Menghapus Data:\n' + errors);
        }
    });
}

window.updatePartisipanModalUI = function(data, jadwalId) {
    $('#detail-matkul').text(data.jadwal.nama_matkul || '-');
    $('#detail-dosen').text(data.jadwal.nama_dosen || '-');
    $('#detail-waktu').text(data.jadwal.waktu || '-');
    $('#detail-jadwal-id').text(jadwalId);
    $('#add-partisipan-jadwal-id').val(jadwalId);

    $('#current-partisipan-count').text(data.partisipan.length); 

    const listContainer = $('#partisipan-list');
    listContainer.empty();
    if (data.partisipan.length === 0) {
        listContainer.append('<p class="text-gray-500">Belum ada mahasiswa terdaftar.</p>');
    } else {
        data.partisipan.forEach(mhs => {
            listContainer.append(`
                <div class="flex justify-between items-center py-1 border-b border-gray-200">
                    <span>${mhs.nama} (${mhs.nim})</span>
                    <button class="text-red-500 hover:text-red-700 text-sm remove-partisipan-btn" data-nim="${mhs.nim}" data-jadwal-id="${jadwalId}">Hapus</button>
                </div>
            `);
        });
    }
    
    const selectMahasiswa = $('#select-mahasiswa');
    selectMahasiswa.empty().append('<option value="">-- Pilih Mahasiswa --</option>');
    data.mahasiswa_all.forEach(mhs => {
        if (!data.partisipan.some(p => p.nim === mhs.nim)) {
            selectMahasiswa.append(`<option value="${mhs.nim}">${mhs.nama} (${mhs.nim})</option>`);
        }
    });
}

$(document).ready(function() {
    $('#search-input-jadwal').on('keyup', function() {
        currentPage = 1;
        renderTableJadwal($(this).val());
    });

    $('#prev-page-jadwal').on('click', function() {
        if (currentPage > 1) {
            currentPage--;
            renderTableJadwal($('#search-input-jadwal').val());
        }
    });

    $('#next-page-jadwal').on('click', function() {
        if (currentPage < totalPages) {
            currentPage++;
            renderTableJadwal($('#search-input-jadwal').val());
        }
    });

    $(document).on('click', '.delete-btn-jadwal', function(e) {
        e.preventDefault();
        const kodeJadwalToDelete = $(this).data('id');
        
        if (confirm(`Yakin ingin menghapus Mata Kuliah dengan Kode ${kodeJadwalToDelete}?`)) {
            deleteJadwal(kodeJadwalToDelete);
        }
    });

    $('#open-modal-btn-jadwal').on('click', function() {
        $('#tambah-jadwal-modal').removeClass('hidden');
        setTimeout(() => { $('#tambah-jadwal-modal > .modal-box').addClass('opacity-100').removeClass('opacity-0'); }, 10);
    });

    $('#close-modal-btn-jadwal').on('click', function() {
        $('#tambah-jadwal-modal').addClass('hidden');
        $('#form-tambah-jadwal')[0].reset();
    });

    $('#close-edit-modal-btn-jadwal').on('click', function() {
        $('#edit-jadwal-modal').addClass('hidden');
        $('#form-edit-jadwal')[0].reset(); 
    });

    $('#tambah-jadwal-modal').on('click', function(e) {
        if (e.target.id === 'tambah-jadwal-modal') {
            $('#close-modal-btn-jadwal').click();
        }
    });

    $('#edit-jadwal-modal').on('click', function(e) {
        if (e.target.id === 'edit-jadwal-modal') {
            $('#close-edit-modal-btn-jadwal').click();
        }
    });

    $('#form-tambah-jadwal').on('submit', function(e) {
        e.preventDefault();
        const formData = $(this).serializeArray();
        
        $.ajax({
            url: '/jadwal/store',
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.status === 'success') {
                    alert('Jadwal berhasil ditambahkan!');
                    
                    window.allJadwalData = response.new_jadwal_data; 
                    renderTableJadwal($('#search-input-jadwal').val()); 
                    $('#close-modal-btn-jadwal').click();
                    
                } else {
                    alert('Gagal: ' + response.message);
                }
            },
            error: function(xhr) {
                
                let errors = 'Terjadi kesalahan server.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errors = Object.values(xhr.responseJSON.errors).map(arr => arr.join(' ')).join('\n');
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errors = xhr.responseJSON.message;
                } else if (xhr.status === 500) {
                    errors = 'Internal Server Error (500). Cek log server Laravel.';
                }
                alert('Gagal Menambah Data:\n' + errors);
            }
        });
    });

    $(document).on('click', '.edit-btn-jadwal', function(e) {
        e.preventDefault();
        const jadwalIdToEdit = $(this).data('id');

        window.fetchFullJadwalData(jadwalIdToEdit, function(fullData) {
            $('#edit-original-jadwal-id').val(fullData.jadwal.jadwal_id); 
            const matkulSelect = $('#edit-kode-matkul');
            matkulSelect.empty().append('<option value="">-- Pilih Mata Kuliah --</option>');

            fullData.matkuls.forEach(matkul => {
                matkulSelect.append(`<option value="${matkul.kode_matkul}">${matkul.nama_matkul}</option>`);
            });

            matkulSelect.val(fullData.jadwal.kode_matkul);
            const dosenSelect = $('#edit-nidn-dosen');
            dosenSelect.empty().append('<option value="">-- Pilih Dosen --</option>');

            fullData.dosens.forEach(dosen => {
                dosenSelect.append(`<option value="${dosen.nidn}">${dosen.nama}</option>`);
            });
            dosenSelect.val(fullData.jadwal.nidn_dosen);

            $('#edit-hari').val(fullData.jadwal.hari);
            $('#edit-jam-mulai').val(fullData.jadwal.jam_mulai);
            $('#edit-jam-selesai').val(fullData.jadwal.jam_selesai);
            $('#edit-jadwal-modal').removeClass('hidden'); 
        });
    });

    $('#form-edit-jadwal').on('submit', function(e) {
        e.preventDefault();
        const formData = $(this).serializeArray();
        
        $.ajax({
            url: "/jadwal/update",
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.status === 'success') {
                    alert(response.message);
                    window.allJadwalData = response.new_jadwal_data;
                    renderTableJadwal($('#search-input-jadwal').val());
                    $('#close-edit-modal-btn-jadwal').click();
                } else {
                    alert('Gagal: ' + response.message);
                }
            },
            error: function(xhr) {
                let errors = 'Terjadi kesalahan server.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errors = Object.values(xhr.responseJSON.errors).map(arr => arr.join(' ')).join('\n');
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errors = xhr.responseJSON.message;
                } else if (xhr.status === 500) {
                    errors = 'Internal Server Error (500). Cek log server Laravel.';
                }
                alert('Gagal Mengedit Data:\n' + errors);
            }
        });
    });

    const jadwalDataElement = $('#jadwal-data-json'); 
    if (jadwalDataElement.length) {
        const jsonString = jadwalDataElement.text().trim();
        try {
            const data = JSON.parse(jsonString);
            if (typeof setJadwalData === 'function') {
                setJadwalData(data);
            }
        } catch (e) {
            console.error("Gagal parsing JSON data Mata Kuliah:", e);
        }
    }

    window.fetchPartisipan = function(jadwalId, callback) {
        $.ajax({
            url: '/jadwal/partisipan/' + jadwalId,
            method: 'GET',
            success: function(response) {
                if (response.status === 'success') {
                    callback(response.data);
                } else {
                    alert('Gagal mengambil data partisipan.');
                }
            },
            error: function() {
                alert('Error server saat mengambil partisipan.');
            }
        });
    }

    $(document).on('click', '.view-partisipan-btn', function(e) {
        e.preventDefault();
        const jadwalId = $(this).data('id');
        
        window.fetchPartisipan(jadwalId, function(data) {
            window.updatePartisipanModalUI(data, jadwalId);
            $('#partisipan-modal').removeClass('hidden');
        });
    });

    $('#close-partisipan-modal-btn').on('click', function() {
        $('#partisipan-modal').addClass('hidden');
        $.ajax({
            url: "/jadwal?json=true",
            method: 'GET',
            success: function(response){
                window.setJadwalData(response.jadwals);
                renderTableJadwal($('#search-input-jadwal').val()); 
            },
            error: function(){
                console.error("Gagal refresh data jadwal utama.");
            }
        });
    });
    $('#modal-overlay-partisipan').on('click', function() {
        $('#close-partisipan-modal-btn').click();
    });

    $('#form-tambah-partisipan').on('submit', function(e) {
        e.preventDefault();
        const formData = $(this).serializeArray();
        
        $.ajax({
            url: '/jadwal/partisipan/add',
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.status === 'success') {
                    window.fetchPartisipan(response.jadwal_id, function(newData){
                        window.updatePartisipanModalUI(newData, response.jadwal_id); 
                    });
                    
                    alert('Mahasiswa berhasil ditambahkan.');
                    $('#select-mahasiswa').val('');
                } else {
                    alert('Gagal: ' + response.message);
                }
            },
            error: function(xhr) { alert('Error: Gagal menambah partisipan.'); }
        });
    });

    $(document).on('click', '.remove-partisipan-btn', function() {
        const nim = $(this).data('nim');
        const jadwalId = $(this).data('jadwal-id');

        if (confirm(`Yakin ingin menghapus mahasiswa NIM ${nim} dari jadwal ini?`)) {
            $.ajax({
                url: '/jadwal/partisipan/remove',
                method: 'POST',
                data: { _token: $('meta[name="csrf-token"]').attr('content'), nim_mahasiswa: nim, jadwal_id: jadwalId },
                success: function(response) {
                    if (response.status === 'success') {
                        window.fetchPartisipan(jadwalId, function(newData){
                            window.updatePartisipanModalUI(newData, jadwalId);
                        });
                        alert('Mahasiswa berhasil dihapus.');
                    } else {
                        alert('Gagal: ' + response.message);
                    }
                },
                error: function() { alert('Error: Gagal menghapus partisipan.'); }
            });
        }
    });
});