<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Sistem — Gudang XYZ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #edf4f2;
            background-image: linear-gradient(rgba(255, 255, 255, 0.55), rgba(255, 255, 255, 0.55)),url("{{ asset('images/9711527.jpg') }}");
            background-size: cover;
        
            color: #1e293b;
            font-size: 16px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .login-card {
            max-width: 960px;
            width: 100%;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 32px rgba(15, 92, 83, 0.12);
            border: 1px solid #d7e7e4;
        }
        .login-left {
            background-color: #0f5c53;
            color: #ffffff;
            padding: 36px 32px;
        }
        .login-right {
            padding: 36px 36px;
        }
        .role-card {
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.22);
            border-radius: 12px;
            padding: 14px 16px;
            cursor: pointer;
            transition: all 0.15s ease;
            text-align: left;
            color: #ffffff;
            width: 100%;
        }
        .role-card:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: #ffffff;
        }
        .role-card.active {
            background: #ffffff;
            color: #0f5c53;
            border-color: #ffffff;
        }
        .role-card.active .role-code {
            color: #0f5c53;
            background: #e6f4f1;
        }
        .role-code {
            display: inline-block;
            font-size: 13px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.18);
            margin-top: 4px;
        }
        .form-label {
            font-weight: 700;
            font-size: 15px;
            color: #0f172a;
        }
        .form-control {
            min-height: 48px;
            font-size: 16px;
            border-radius: 10px;
            border: 1.5px solid #cbd5e1;
        }
        .form-control:focus {
            border-color: #0f5c53;
            box-shadow: 0 0 0 0.2rem rgba(15, 92, 83, 0.18);
        }
        .btn-tosca {
            background-color: #0f5c53;
            border-color: #0f5c53;
            color: #ffffff;
            min-height: 50px;
            font-size: 17px;
            font-weight: 700;
            border-radius: 10px;
        }
        .btn-tosca:hover {
            background-color: #0a443d;
            border-color: #0a443d;
            color: #ffffff;
        }
        .btn-toggle-pass {
            min-width: 52px;
            border: 1.5px solid #cbd5e1;
            border-left: none;
            border-radius: 0 10px 10px 0;
            background: #f8fafc;
            color: #334155;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="row g-0">
            <div class="col-lg-5 login-left d-flex flex-column justify-content-between">
                <div class="flex-grow-1 d-flex flex-column justify-content-center align-items-center text-center">
                    <i class="bi bi-box-seam-fill mb-4" style="font-size: 6rem; line-height: 1;"></i>
                    <span class="fs-3 fw-bold">Gudang XYZ</span>
                </div>
                <div class="mt-4 pt-3 border-top border-light border-opacity-25 small">
                    Hubungi Admin Untuk pendaftaran Akun dan Kode Akses.
                </div>
            </div>

            <div class="col-lg-7 login-right">
                <h2 class="fw-bold mb-1">LOGIN</h2>

                @if(session('success'))
                    <div class="alert alert-success fw-semibold border-2">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger fw-semibold border-2">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.proses') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Email@gmail.com" required>
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" id="username" name="username" class="form-control" value="{{ old('username') }}" placeholder="Username" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <div class="input-group">
                            <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
                            <button type="button" class="btn btn-toggle-pass" onclick="togglePassword()" aria-label="Tampilkan kata sandi">
                                <i class="bi bi-eye-fill fs-5" id="ikon-password"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="kode_akses" class="form-label">Kode Akses</label>
                        <input type="text" id="kode_akses" name="kode_akses" class="form-control" value="{{ old('kode_akses') }}" placeholder="Masukkan Kode Akses Yang Dimiliki" required>
                    </div>

                    <button type="submit" class="btn btn-tosca w-100">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function pilihPeran(tombol) {
            document.querySelectorAll('.role-card').forEach(function (item) {
                item.classList.remove('active');
            });
            tombol.classList.add('active');
            document.getElementById('kode_akses').value = tombol.getAttribute('data-kode');
        }

        function togglePassword() {
            var input = document.getElementById('password');
            var ikon = document.getElementById('ikon-password');
            if (input.type === 'password') {
                input.type = 'text';
                ikon.classList.remove('bi-eye-fill');
                ikon.classList.add('bi-eye-slash-fill');
            } else {
                input.type = 'password';
                ikon.classList.remove('bi-eye-slash-fill');
                ikon.classList.add('bi-eye-fill');
            }
        }
    </script>
</body>
</html>