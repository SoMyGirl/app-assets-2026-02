/* assets/js/app.js */

const { createApp } = Vue;

createApp({
    data() {
        return {
            daftarBarang: [],
            isDark: false,
            // Object untuk menampung data inputan form
            formBaru: {
                nama_barang: '',
                kategori: 'Elektronik',
                stok: 0
            }
        }
    },
    mounted() {
        // Saat aplikasi dimuat, jalankan fungsi ini
        this.ambilData();
        this.cekTema();
    },
    methods: {
        // 1. Ambil Data dari API
        ambilData() {
            fetch('api.php?action=get_items')
                .then(res => res.json())
                .then(data => {
                    // Jika belum login (status gagal), reload biar balik ke login page
                    if(data.status === 'gagal') { 
                        window.location.reload(); 
                    } else { 
                        this.daftarBarang = data; 
                    }
                });
        },

        // 2. Fungsi Simpan Barang (Create)
        simpanBarang() {
            fetch('api.php?action=add_item', {
                method: 'POST',
                body: JSON.stringify(this.formBaru)
            })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'sukses') {
                    alert("Data Berhasil Disimpan!");
                    this.ambilData(); // Refresh tabel
                    
                    // Reset Form
                    this.formBaru = { nama_barang: '', kategori: 'Elektronik', stok: 0 };

                    // Tutup Modal secara manual (Bootstrap 5)
                    const modalEl = document.getElementById('modalTambah');
                    const modalInstance = bootstrap.Modal.getInstance(modalEl);
                    modalInstance.hide();
                } else {
                    alert("Gagal: " + data.pesan);
                }
            });
        },

        // 3. Fungsi Logout
        prosesLogout() {
            if(confirm("Yakin ingin keluar dari sistem?")) {
                fetch('api.php?action=logout')
                    .then(() => window.location.reload());
            }
        },

        // 4. Logika Dark Mode
        cekTema() {
            if(localStorage.getItem('tema') === 'dark') {
                this.isDark = true;
                document.documentElement.setAttribute('data-bs-theme', 'dark');
            }
        },
        gantiTema() {
            this.isDark = !this.isDark;
            const tema = this.isDark ? 'dark' : 'light';
            document.documentElement.setAttribute('data-bs-theme', tema);
            localStorage.setItem('tema', tema);
        }
    }
}).mount('#app');