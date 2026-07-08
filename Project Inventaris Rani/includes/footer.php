            </div> <!-- Penutup dari content-wrapper -->
        </main> <!-- Penutup dari main-content -->
    </div> <!-- Penutup dari dashboard-container -->

    <!-- Komponen Custom Modal HTML (Tersembunyi secara default) -->
    <div id="deleteModal" class="modal-overlay">
        <div class="modal-content">
            <i class="fas fa-trash-alt modal-icon"></i>
            <h3>Konfirmasi Penghapusan</h3>
            <p>Apakah Anda yakin ingin menghapus <strong id="deleteItemName" style="color: var(--dark);"></strong> dari sistem?<br><small style="color: var(--text-muted);">Tindakan ini tidak dapat dibatalkan.</small></p>
            <div class="modal-actions">
                <button type="button" id="cancelDeleteBtn" class="btn btn-secondary"><i class="fas fa-times"></i> Batal</button>
                <a href="#" id="confirmDeleteBtn" class="btn btn-danger"><i class="fas fa-check"></i> Ya, Hapus Data</a>
            </div>
        </div>
    </div>

    <!-- Memanggil File JavaScript Custom -->
    <script src="../../assets/js/script.js"></script>
</body>
</html>
