<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventory App</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="assets/css/style.css">
    
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
</head>
<body class="login-body">

    <div id="login-app">
        <div class="card card-login p-4 p-md-5">
            <div class="card-body text-center">
                
                <div class="mb-4 login-icon-header">
                     <i class="bi bi-shield-lock-fill"></i>
                </div>

                <h3 class="fw-bold mb-1">Welcome Back!</h3>
                <p class="text-muted mb-4">Silakan login untuk akses inventaris.</p>

                <div v-if="pesanError" class="alert alert-danger rounded-pill py-2 text-small mb-4">
                    <i class="bi bi-exclamation-circle-fill me-2"></i> {{ pesanError }}
                </div>

                <form @submit.prevent="prosesLogin">
                    <div class="mb-3 text-start">
                        <label class="form-label fw-semibold ms-2">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-0 ps-3 position-absolute" style="z-index: 10; margin-top: 10px; color: #aaa;">
                                <i class="bi bi-person"></i>
                            </span>
                            <input type="text" v-model="username" class="form-control form-control-custom ps-5" placeholder="Masukan username..." required>
                        </div>
                    </div>
                    <div class="mb-4 text-start">
                        <label class="form-label fw-semibold ms-2">Password</label>
                         <div class="input-group">
                            <span class="input-group-text bg-transparent border-0 ps-3 position-absolute" style="z-index: 10; margin-top: 10px; color: #aaa;">
                                <i class="bi bi-key"></i>
                            </span>
                            <input type="password" v-model="password" class="form-control form-control-custom ps-5" placeholder="Masukan password..." required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-gradient w-100">
                        MASUK SEKARANG <i class="bi bi-arrow-right-short fs-4 ms-2"></i>
                    </button>
                </form>
            </div>
        </div>
        <div class="text-center mt-3 text-white-50 text-small">
            <small>UKK RPL Project 2024 &copy; SMK Bisa</small>
        </div>
    </div>

    <script>
        const { createApp } = Vue;
        createApp({
            data() { return { username: '', password: '', pesanError: '' } },
            mounted() {
                const tema = localStorage.getItem('tema') || 'light';
                document.documentElement.setAttribute('data-bs-theme', tema);
            },
            methods: {
                prosesLogin() {
                    this.pesanError = '';
                    fetch('api.php?action=login', {
                        method: 'POST',
                        body: JSON.stringify({ username: this.username, password: this.password })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if(data.status === 'sukses') { window.location.reload(); } 
                        else { 
                            this.pesanError = data.pesan;
                            // Efek getar sederhana
                            const card = document.querySelector('.card-login');
                            card.classList.add('shake');
                            setTimeout(() => card.classList.remove('shake'), 500);
                        }
                    });
                }
            }
        }).mount('#login-app');
    </script>
</body>
</html>