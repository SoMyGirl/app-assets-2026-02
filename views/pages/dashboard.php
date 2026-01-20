<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Inventory App</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="dashboard-body">

    <div id="app" class="wrapper">
        
        <nav id="sidebar" class="bg-body-tertiary">
            <div class="sidebar-header">
                <h4 class="mb-0 fw-bold"><i class="bi bi-box-seam-fill"></i> INVENTORY</h4>
                <small>Admin Dashboard</small>
            </div>
            <ul class="list-unstyled p-3">
                <li class="mb-2">
                    <a href="#" class="btn btn-light w-100 text-start fw-bold shadow-sm">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="mt-5">
                    <button class="btn btn-danger w-100" @click="prosesLogout">
                        <i class="bi bi-box-arrow-left"></i> Logout
                    </button>
                </li>
            </ul>
        </nav>

        <div id="content" class="bg-body-secondary">
            
            <nav class="navbar navbar-expand-lg bg-body rounded-3 shadow-sm mb-4 px-3">
                <div class="container-fluid">
                    <span class="navbar-text fw-bold text-primary">Selamat Datang, Admin!</span>
                    <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" @click="gantiTema">
                        <i class="bi" :class="isDark ? 'bi-sun-fill' : 'bi-moon-fill'"></i>
                        {{ isDark ? 'Light' : 'Dark' }}
                    </button>
                </div>
            </nav>

            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card card-custom bg-primary text-white p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="fw-bold mb-0">{{ daftarBarang.length }}</h2>
                                <small>Total Aset</small>
                            </div>
                            <i class="bi bi-box-seam fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-custom bg-body">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold">Daftar Barang</h5>
                    <button class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                        <i class="bi bi-plus-lg me-1"></i> Tambah
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="barang in daftarBarang" :key="barang.id">
                                    <td><span class="badge bg-secondary font-monospace">{{ barang.kode_barang }}</span></td>
                                    <td class="fw-bold">{{ barang.nama_barang }}</td>
                                    <td>{{ barang.kategori }}</td>
                                    <td>{{ barang.stok }} Unit</td>
                                    <td>
                                        <span v-if="barang.stok > 10" class="badge bg-success bg-opacity-75">Aman</span>
                                        <span v-else class="badge bg-warning text-dark">Menipis</span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info text-white me-1"><i class="bi bi-pencil-square"></i></button>
                                        <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <div v-if="daftarBarang.length === 0" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Belum ada data barang.
                        </div>
                    </div>
                </div>
            </div>

        </div> <?php include 'views/components/modals.php'; ?>

    </div> <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/app.js"></script>

</body>
</html>