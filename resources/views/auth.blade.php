<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login & Register | Klinik SCM</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<div class="main-bg"></div>

<div class="container-auth" id="containerAuth">
    
    <!-- FORM BOX -->
    <div class="form-wrapper">
        <form method="POST" action="/login" id="authForm" class="form-box">
            @csrf
            
            <div class="form-header">
                <h2 id="formTitle">Selamat Datang</h2>
                <p id="formSubtitle">Masuk untuk melanjutkan ke dashboard.</p>
            </div>

            <!-- REGISTER -->
            <div class="input-wrapper register-only">
                <label for="name" class="input-label">NAMA LENGKAP</label>
                <div class="input-group">
                    <span class="input-icon"><i class="bi bi-person-vcard"></i></span>
                    <input type="text" name="name" id="name" placeholder="Masukkan nama lengkap Anda" value="{{ old('name') }}">
                </div>
            </div>
            <div class="input-wrapper register-only">
                <label for="email" class="input-label">ALAMAT EMAIL</label>
                <div class="input-group">
                    <span class="input-icon"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" id="email" placeholder="Contoh: budi@email.com" value="{{ old('email') }}">
                </div>
            </div>

            <!-- UMUM -->
            <div class="input-wrapper">
                <label for="username" class="input-label" id="usernameLabel">EMAIL / USERNAME</label>
                <div class="input-group">
                    <span class="input-icon"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" id="username" placeholder="Masukkan email atau username" required value="{{ old('username') }}">
                </div>
            </div>
            
            <div class="input-wrapper">
                <div class="d-flex justify-content-between align-items-end mb-1" style="display:flex; justify-content:space-between;">
                    <label for="password" class="input-label mb-0">KATA SANDI</label>
                    <a href="{{ route('password.request') }}" class="forgot-link login-only">Lupa sandi?</a>
                </div>
                <div class="input-group">
                    <span class="input-icon"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="password" placeholder="••••••••" required>
                    <span class="toggle-password" onclick="togglePasswordCustom('password', this)">
                        <i class="bi bi-eye-slash"></i>
                    </span>
                </div>
            </div>

            <!-- REGISTER -->
            <div class="input-wrapper register-only">
                <label for="password_confirmation" class="input-label">KONFIRMASI SANDI</label>
                <div class="input-group">
                    <span class="input-icon"><i class="bi bi-shield-lock"></i></span>
                    <input type="password" name="password_confirmation" id="password_confirmation" placeholder="••••••••">
                    <span class="toggle-password" onclick="togglePasswordCustom('password_confirmation', this)">
                        <i class="bi bi-eye-slash"></i>
                    </span>
                </div>
            </div>

            <!-- REGISTER: PILIH ROLE -->
            <div class="input-wrapper register-only">
                <label for="role" class="input-label">PILIH ROLE</label>
                <div class="input-group">
                    <span class="input-icon"><i class="bi bi-person-badge"></i></span>
                    <select name="role" id="role" class="form-control custom-select" style="width: 100%; padding: 15px 40px 15px 45px; border-radius: 14px; border: 1.5px solid #e2e8f0; background: #f8fafc; color: #0f172a; font-size: 14px; font-weight: 500; appearance: none; -webkit-appearance: none; cursor: pointer;">
                        <option value="admin">Administrator (Akses Penuh)</option>
                        <option value="manajer">Manajer (Hanya Memantau)</option>
                    </select>
                </div>
            </div>

            <div class="options login-only">
                <label class="remember-me"><input type="checkbox" name="remember"> Ingat sesi saya</label>
            </div>

            <button type="submit" id="submitBtn" class="btn-submit">Masuk ke Sistem <i class="bi bi-arrow-right ms-2"></i></button>

            <div class="divider login-only"><span>DEMO LOGIN</span></div>

            <div class="demo-logins login-only">
                <div class="demo-buttons">
                    <button type="button" class="btn-demo" onclick="document.getElementById('username').value='admin'; document.getElementById('password').value='password';"><i class="bi bi-person-workspace"></i>Admin</button>
                    <button type="button" class="btn-demo" onclick="document.getElementById('username').value='manajer'; document.getElementById('password').value='password';"><i class="bi bi-person-lines-fill"></i>Manajer</button>
                </div>
            </div>

            <div class="toggle-link" onclick="toggleModeCustom()" id="toggleText">
                Belum punya akun? <span>Daftar disini</span>
            </div>
        </form>
    </div>

    <!-- OVERLAY -->
    <div class="overlay-container">
        <div class="overlay">
            <div class="gradient-overlay" style="background-image:url('{{ asset('img/pharmacy_bg.png') }}');"></div>
            <div class="overlay-panel">
                <h1 id="title">Klinik SCM</h1>
                <div id="authLogo" class="auth-logo">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo Apotek">
                </div>
                <p id="desc">Sistem Cerdas Manajemen Apotek & Klinik Terpadu. Kelola dengan mudah, aman, dan cepat.</p>
                <button type="button" onclick="toggleModeCustom()" id="switchBtn">Daftar Akun Baru</button>
            </div>
        </div>
    </div>

</div>

<!-- HIDDEN PANEL TO PREVENT AUTH.JS ERROR -->
<div id="panel" style="display:none;"></div>

<script src="{{ asset('js/auth.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let isLoginCustom = true;
    
    window.togglePasswordCustom = function(inputId, iconSpan) {
        const input = document.getElementById(inputId);
        const icon = iconSpan.querySelector('i');
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        } else {
            input.type = "password";
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        }
    };

    window.toggleModeCustom = function() {
        const containerAuth = document.getElementById('containerAuth');
        const formTitle = document.getElementById('formTitle');
        const formSubtitle = document.getElementById('formSubtitle');
        const submitBtn = document.getElementById('submitBtn');
        const form = document.getElementById('authForm');
        const title = document.getElementById('title');
        const desc = document.getElementById('desc');
        const switchBtn = document.getElementById('switchBtn');
        const usernameLabel = document.getElementById('usernameLabel');
        const toggleText = document.getElementById('toggleText');

        containerAuth.classList.toggle('register-mode');

        if(isLoginCustom){
            // To Register
            formTitle.innerText = "Buat Akun Baru";
            formSubtitle.innerText = "Lengkapi data untuk bergabung ke Klinik SCM.";
            submitBtn.innerHTML = "Daftar Sekarang <i class='bi bi-arrow-right ms-2'></i>";
            title.innerText = "Sudah Punya Akun?";
            desc.innerText = "Masuk untuk kembali memantau klinik Anda.";
            switchBtn.innerText = "Masuk ke Sistem";
            usernameLabel.innerText = "USERNAME";
            toggleText.innerHTML = "Sudah punya akun? <span>Masuk disini</span>";
            form.action = "/register";
            
            // Set required fields for register
            document.getElementById('name').required = true;
            document.getElementById('email').required = true;
            document.getElementById('password_confirmation').required = true;
            
            isLoginCustom = false;
        } else {
            // To Login
            formTitle.innerText = "Selamat Datang";
            formSubtitle.innerText = "Masuk untuk melanjutkan ke dashboard.";
            submitBtn.innerHTML = "Masuk ke Sistem <i class='bi bi-arrow-right ms-2'></i>";
            title.innerText = "Klinik SCM";
            desc.innerText = "Sistem Cerdas Manajemen Apotek & Klinik Terpadu. Kelola dengan mudah, aman, dan cepat.";
            switchBtn.innerText = "Daftar Akun Baru";
            usernameLabel.innerText = "EMAIL / USERNAME";
            toggleText.innerHTML = "Belum punya akun? <span>Daftar disini</span>";
            form.action = "/login";
            
            // Remove required fields for login
            document.getElementById('name').required = false;
            document.getElementById('email').required = false;
            document.getElementById('password_confirmation').required = false;
            
            isLoginCustom = true;
        }
    }
    
    // Override the default toggleMode from auth.js so the buttons calling it still work properly!
    window.toggleMode = window.toggleModeCustom;

    // Modern Toast Notification (No Icon, Bright Colors)
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        icon: false, /* Hilangkan Icon sepenuhnya */
        timer: 4000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    @if(session('success'))
        Toast.fire({ 
            title: '{{ session('success') }}', 
            customClass: { popup: 'modern-toast toast-success', title: 'modern-toast-title' } 
        });
    @endif
    @if(session('error'))
        Toast.fire({ 
            title: '{{ session('error') }}', 
            customClass: { popup: 'modern-toast toast-error', title: 'modern-toast-title' } 
        });
    @endif
    @if($errors->any())
        Toast.fire({ 
            title: '{{ $errors->first() }}', 
            customClass: { popup: 'modern-toast toast-warning', title: 'modern-toast-title' } 
        });
    @endif
</script>
</body>
</html>