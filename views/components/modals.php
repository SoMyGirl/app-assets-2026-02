<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">Tambah Barang Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body">
                <form @submit.prevent="simpanBarang">
                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" v-model="formBaru.nama_barang" class="form-control" placeholder="Contoh: Laptop Gaming" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select v-model="formBaru.kategori" class="form-select">
                            <option value="Elektronik">Elektronik</option>
                            <option value="Furniture">Furniture</option>
                            <option value="Aksesoris">Aksesoris</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok Awal</label>
                        <input type="number" v-model="formBaru.stok" class="form-control" min="0" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary fw-bold">SIMPAN DATA</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>