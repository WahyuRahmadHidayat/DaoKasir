<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kasir UMKM Dao</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary:#232f42; --primary-light:#60a5fa; --text-muted:#cbd5e1; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:1rem; position:relative;
            background-image: url('https://i.pinimg.com/1200x/68/8e/87/688e8703c49f9b2186ba6dda179b6d8f.jpg');
            background-size:cover; background-position:center; background-repeat:no-repeat; background-attachment:fixed;
        }
        body::before { content:''; position:fixed; inset:0; background:rgba(21,30,36,0.4); z-index:0; }
        .login-wrapper { width:100%; max-width:460px; position:relative; z-index:1; }
        .login-card { background:rgba(255,255,255,0.12); backdrop-filter:blur(25px) saturate(180%); -webkit-backdrop-filter:blur(25px) saturate(180%); border:1px solid rgba(255,255,255,0.25); border-radius:24px; padding:2.5rem 2rem; box-shadow:0 15px 50px rgba(0,0,0,0.3), inset 0 1px 0 rgba(255,255,255,0.15); }
        .login-brand { text-align:center; margin-bottom:2rem; padding-bottom:1.5rem; border-bottom:1px solid rgba(255,255,255,0.15); }
        .brand-icon { width:70px; height:70px; background:linear-gradient(135deg,var(--primary),var(--primary-light)); border-radius:18px; display:flex; align-items:center; justify-content:center; margin:0 auto 1rem; color:white; box-shadow:0 8px 25px rgba(59,130,246,0.4); }
        .brand-icon svg { width:38px; height:38px; }
        .login-brand h2 { color:white; font-weight:700; font-size:1.5rem; margin-bottom:0.3rem; }
        .login-brand p { color:var(--text-muted); font-size:0.9rem; margin:0; }
        .form-group { margin-bottom:1.5rem; }
        .form-label { display:block; color:white; font-weight:600; font-size:0.9rem; margin-bottom:0.6rem; }
        .form-label i { color:rgba(255,255,255,0.7); margin-right:0.5rem; }
        .form-control { width:100%; background:rgba(255,255,255,0.1); backdrop-filter:blur(10px); border:1px solid rgba(255,255,255,0.2); color:white; border-radius:12px; height:54px; padding:0 1.2rem; font-size:0.95rem; transition:all 0.3s; }
        .form-control::placeholder { color:rgba(255,255,255,0.5); }
        .form-control:focus { background:rgba(255,255,255,0.18); border-color:var(--primary-light); box-shadow:0 0 0 4px rgba(59,130,246,0.2); color:white; outline:none; }
        .toggle-password { position:absolute; right:1rem; top:50%; transform:translateY(-50%); color:rgba(39, 18, 18, 0.6); cursor:pointer; padding:0.4rem; border-radius:6px; background:none; border:none; font-size:1rem; z-index:2; }
        .toggle-password:hover { color:rgb(56, 37, 37); background:rgba(255,255,255,0.15); }
        .input-wrapper { position:relative; }
        .error-message { color:#fca5a5; font-size:0.8rem; margin-top:0.4rem; display:flex; align-items:center; gap:0.3rem; }
        .form-options { display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; }
        .form-check { display:flex; align-items:center; gap:0.6rem; }
        .form-check-input { width:18px; height:18px; border-radius:5px; border:1px solid rgba(255,255,255,0.4); background:rgba(255,255,255,0.1); cursor:pointer; margin:0; }
        .form-check-input:checked { background-color:var(--primary); border-color:var(--primary); }
        .form-check-label { color:var(--text-muted); font-size:0.875rem; cursor:pointer; }
        .forgot-link { color:var(--primary-light); text-decoration:none; font-size:0.875rem; font-weight:500; }
        .forgot-link:hover { color:white; }
        .btn-login { width:100%; background:linear-gradient(135deg,var(--primary),var(--primary-light)); border:none; color:white; padding:0.9rem; border-radius:12px; font-weight:600; font-size:1rem; cursor:pointer; transition:all 0.3s; box-shadow:0 8px 25px rgba(43, 57, 80, 0.35); }
        .btn-login:hover { transform:translateY(-2px); box-shadow:0 12px 35px rgba(33, 36, 39, 0.5); }
        .alert-custom { background:rgba(239,68,68,0.2); border:1px solid rgba(239,68,68,0.4); color:#fecaca; border-radius:10px; padding:0.9rem 1rem; display:flex; align-items:center; gap:0.6rem; margin-bottom:1.5rem; }
        .login-footer { text-align:center; margin-top:1.5rem; padding-top:1.5rem; border-top:1px solid rgba(255,255,255,0.15); }
        .login-footer p { color:var(--text-muted); font-size:0.8rem; margin:0; }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-brand">
                <div class="brand-icon">
                    <i class="fa-solid fa-shop"></i>
                        <path d="M0 0h24v24H0z" fill="none"/>
                        <path fill="currentColor" d="M5 6h14c.55 0 1-.45 1-1s-.45-1-1-1H5c-.55 0-1 .45-1 1s.45 1 1 1m15.16 1.8c-.09-.46-.5-.8-.98-.8H4.82c-.48 0-.89.34-.98.8l-1 5c-.12.62.35 1.2.98 1.2H4v5c0 .55.45 1 1 1h8c.55 0 1-.45 1-1v-5h4v5c0 .55.45 1 1 1s1-.45 1-1v-5h.18c.63 0 1.1-.58.98-1.2zM12 18H6v-4h6z"/>
                    </svg>
                </div>
                <h2>Dao Kasir Surgawi</h2>
                <p>Sistem Kasir Dao Hidup & Mati</p>
            </div>

            @if($errors->any())
                <div class="alert-custom">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email" class="form-label"><i class="fas fa-envelope"></i>Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="contoh@email.com" value="{{ old('email') }}" required autofocus>
                    @error('email') <div class="error-message"><i class="fas fa-exclamation-circle"></i>{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="password" class="form-label"><i class="fas fa-lock"></i>Password</label>
                    <div class="input-wrapper">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                        <button type="button" class="toggle-password" onclick="let p=document.getElementById('password'),i=this.querySelector('i');if(p.type==='password'){p.type='text';i.classList.replace('fa-eye','fa-eye-slash');}else{p.type='password';i.classList.replace('fa-eye-slash','fa-eye');}">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password') <div class="error-message"><i class="fas fa-exclamation-circle"></i>{{ $message }}</div> @enderror
                </div>
                <div class="form-options">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                </div>
                <button type="submit" class="btn-login">Masuk</button>
            </form>
            <div class="login-footer">
                <p>© {{ date('Y') }} <strong>DaoKasir Surgawi</strong></p>
            </div>
        </div>
    </div>
</body>
</html>