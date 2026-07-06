<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Arutala Coffee Roastery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body {
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .icon-kopi {
            font-size: 45px;
            color: #654321;
        }

        .form-label {
            font-weight: 600;
            font-size: 15px;
            margin-bottom: 5px;
        }

        /* Border utama untuk seluruh input group */
        .input-group {
            border: 1px solid #8c8c8c;
            transition: border-color 0.2s ease-in-out;
        }

        /* 🎯 OPTIMASI: Efek premium saat kolom input atau tombol mata sedang diklik/fokus */
        .input-group:focus-within {
            border-color: #6a4a33;
            box-shadow: 0 0 0 1px #6a4a33;
        }

        /* Hilangkan border masing-masing elemen di dalam grup */
        .input-group-text,
        .form-control,
        .btn-mata {
            border: none !important;
            border-radius: 0;
        }

        .input-group-text {
            background-color: transparent;
            color: #6c757d;
        }

        .btn-mata {
            background-color: transparent;
        }

        .btn-mata:focus,
        .btn-mata:hover,
        .btn-mata:active {
            box-shadow: none;
            background-color: transparent;
        }

        .form-control:focus {
            box-shadow: none;
        }

        .btn-masuk {
            background-color: #6a4a33; 
            color: white;
            border-radius: 0;
            font-weight: 500;
        }

        .btn-masuk:hover {
            background-color: #533a28;
            color: white;
        }

        .link-lupa {
            font-size: 13px;
            color: #000000;
            text-decoration: none;
            font-weight: 600;
        }

        .link-lupa:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="login-container">
        
        <div class="text-center mb-4">
            <i class="bi bi-cup-hot-fill icon-kopi"></i>
            <h3 class="fw-bold mt-3 mb-1" style="color: #1a1a1a;">Selamat Datang!</h3>
            <p class="text-muted" style="font-size: 14px;">Silakan masuk ke akun Arutala Coffee Anda</p>
            
            <!-- 🎯 PERBAIKAN VALIDASI: Alert dipisahkan keluar dari tag <p> agar tidak merusak susunan DOM -->
            @if(session('error'))
                <div class="alert alert-danger py-2 text-center mt-3 mb-0" style="font-size: 14px; border-radius: 0;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                </div>
            @endif
        </div>

        <form action="/proses-login" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="text" name="username" class="form-control ps-0" placeholder="Masukkan username Anda" required>
                </div>
            </div>

            <div class="mb-2">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="inputPassword" class="form-control ps-0" placeholder="Masukkan password Anda" required>
                    <button class="btn btn-mata text-muted" type="button" id="togglePassword">
                        <i class="bi bi-eye-slash" id="iconMata"></i>
                    </button>
                </div>
            </div>

            <div class="text-end mb-4">
                <a href="#" class="link-lupa">Lupa password?</a>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-masuk py-2">Masuk</button>
            </div>
            
        </form>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('inputPassword');
            const iconMata = document.getElementById('iconMata');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                iconMata.classList.replace('bi-eye-slash', 'bi-eye');
            } else {
                passwordInput.type = 'password';
                iconMata.classList.replace('bi-eye', 'bi-eye-slash');
            }
        });
    </script>
</body>
</html>