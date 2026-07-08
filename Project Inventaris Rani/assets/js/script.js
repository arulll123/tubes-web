document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Sidebar Toggle untuk Tampilan Mobile
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.querySelector('.sidebar');
    
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
    }

    // 2. Custom Modal untuk Konfirmasi Hapus Data
    const deleteButtons = document.querySelectorAll('.btn-delete');
    const modal = document.getElementById('deleteModal');
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    const cancelBtn = document.getElementById('cancelDeleteBtn');
    
    if (deleteButtons.length > 0 && modal) {
        deleteButtons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault(); // Mencegah link langsung berpindah halaman
                
                // Ambil data dari atribut tombol
                const url = this.getAttribute('href');
                const itemName = this.getAttribute('data-name');
                
                // Pasang data ke dalam modal
                document.getElementById('deleteItemName').textContent = itemName;
                confirmBtn.setAttribute('href', url);
                
                // Tampilkan Modal
                modal.classList.add('active');
            });
        });
        
        // Tutup modal jika tombol batal diklik
        cancelBtn.addEventListener('click', function() {
            modal.classList.remove('active');
        });
        
        // Tutup modal jika user mengklik area luar modal
        window.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.classList.remove('active');
            }
        });
    }

    // 3. Validasi Form secara Real-time Sisi Klien (Client-Side)
    const formBarang = document.getElementById('formBarang');
    
    if (formBarang) {
        formBarang.addEventListener('submit', function(e) {
            let isValid = true;
            
            // Mengambil semua input dan select yang wajib diisi
            const inputs = formBarang.querySelectorAll('input[required], select[required]');
            
            inputs.forEach(input => {
                // Reset styling error sebelumnya
                input.classList.remove('is-invalid');
                let existingError = input.parentNode.querySelector('.invalid-feedback');
                if (existingError) {
                    existingError.remove();
                }

                // Cek apakah field kosong
                if (input.value.trim() === '') {
                    isValid = false;
                    showError(input, 'Bagian ini tidak boleh kosong!');
                }
            });

            // Validasi khusus untuk field Stok (tidak boleh negatif)
            const stokInput = document.getElementById('stok');
            if (stokInput && stokInput.value.trim() !== '') {
                if (parseInt(stokInput.value) < 0) {
                    isValid = false;
                    // Hapus error kosong sebelumnya jika ada, ganti dengan error negatif
                    let existingError = stokInput.parentNode.querySelector('.invalid-feedback');
                    if (existingError) existingError.remove();
                    
                    showError(stokInput, 'Jumlah stok tidak boleh bernilai negatif!');
                }
            }

            // Jika ada yang tidak valid, batalkan proses submit ke server (PHP)
            if (!isValid) {
                e.preventDefault();
            }
        });

        // Fungsi pembantu untuk memunculkan pesan error di bawah input
        function showError(inputElement, messageText) {
            inputElement.classList.add('is-invalid');
            const span = document.createElement('span');
            span.className = 'invalid-feedback';
            span.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${messageText}`;
            inputElement.parentNode.appendChild(span);
        }
    }
    
    // 4. Efek otomatis menghilangkan alert (Pesan sukses/error) setelah 5 detik
    const alerts = document.querySelectorAll('.alert');
    if(alerts.length > 0) {
        setTimeout(() => {
            alerts.forEach(alert => {
                alert.style.transition = "opacity 0.5s ease";
                alert.style.opacity = "0";
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    }

    // 5. Live Search Table Filter secara Real-time
    const searchInputs = document.querySelectorAll('.live-search');
    searchInputs.forEach(input => {
        input.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            const table = this.closest('.card').querySelector('.table');
            
            if (table) {
                const trs = table.querySelectorAll('tbody tr');
                trs.forEach(tr => {
                    // Hindari baris "Tidak ada data"
                    if (tr.querySelector('td[colspan]')) return;
                    
                    const textContent = tr.textContent.toLowerCase();
                    if (textContent.includes(filter)) {
                        tr.style.display = '';
                    } else {
                        tr.style.display = 'none';
                    }
                });
            }
        });
    });
});
