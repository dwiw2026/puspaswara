<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - SMA PGRI 1 Mojokerto</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #15803d, #166534); min-height: 100vh; display: flex; align-items: center; justify-content: center;}
        .login-card { background: white; border-radius: 20px; box-shadow: 0 20px 50px rgba(0,0,0,0.2); overflow: hidden; width: 100%; max-width: 900px; display: flex; flex-direction: row;}
        .login-left { background: url('https://images.unsplash.com/photo-1523050335392-93851179ae22?q=80&w=800') center/cover; width: 50%; padding: 40px; color: white; display: flex; flex-direction: column; justify-content: space-between; position: relative;}
        .login-left::before { content: ''; position: absolute; top:0; left:0; right:0; bottom:0; background: linear-gradient(to bottom, rgba(21,128,61,0.8), rgba(21,128,61,0.9)); z-index: 1;}
        .login-left-content { position: relative; z-index: 2; height: 100%; display: flex; flex-direction: column; justify-content: center;}
        .login-right { width: 50%; padding: 50px; }
        .form-control { border-radius: 10px; padding: 12px 20px; border: 1px solid #e2e8f0; background-color: #f8fafc;}
        .form-control:focus { box-shadow: 0 0 0 3px rgba(21,128,61,0.2); border-color: #15803d; background-color: white;}
        .btn-login { background-color: #facc15; color: #1e293b; border: none; font-weight: 700; border-radius: 10px; padding: 12px; transition: 0.3s; width: 100%; text-transform: uppercase; letter-spacing: 1px;}
        .btn-login:hover { background-color: #eab308; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(250, 204, 21, 0.3);}
        @media (max-width: 768px) {
            .login-card { flex-direction: column; max-width: 450px;}
            .login-left { width: 100%; height: 200px; padding: 20px;}
            .login-right { width: 100%; padding: 30px;}
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-left d-none d-md-flex">
            <div class="login-left-content">
                <div class="mb-auto">
                    <!-- Placeholder Logo -->
                    <i class="fas fa-graduation-cap text-warning fs-1 mb-3"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-3 font-family-outfit" style="font-family: 'Outfit';">Welcome Back!</h2>
                    <p class="opacity-75">Sistem Manajemen Informasi Portal Resmi SMA PGRI 1 Kota Mojokerto.</p>
                </div>
            </div>
        </div>
        <div class="login-right">
            <div class="text-center mb-4 d-md-none">
                <i class="fas fa-graduation-cap text-success fs-1 mb-2"></i>
                <h4 class="fw-bold text-success">SMA PGRI 1</h4>
            </div>
            
            <h4 class="fw-bold mb-1 text-dark">Admin Login</h4>
            <p class="text-muted mb-4 small">Silakan masuk menggunakan kredensial Anda.</p>

            @if($errors->any())
                <div class="alert alert-danger p-2 small border-0 bg-danger-subtle text-danger rounded-3 mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">Alamat Email</label>
                    <input type="email" name="email" class="form-control" placeholder="admin@sekolah.com" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="mb-4">
                    <div class="d-flex justify-content-between">
                        <label class="form-label text-muted small fw-bold">Kata Sandi</label>
                    </div>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <div class="mb-4 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label text-muted small" for="remember">Ingat Saya</label>
                </div>
                <button type="submit" class="btn btn-login">Masuk Sistem <i class="fas fa-arrow-right ms-2"></i></button>
            </form>
            <div class="mt-4 text-center">
                <a href="{{ url('/') }}" class="text-muted text-decoration-none small"><i class="fas fa-home me-1"></i> Kembali ke Beranda</a>
            </div>
        </div>
    </div>

</body>
</html>
