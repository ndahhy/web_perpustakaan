@extends('layouts.app')

@section('content')
<style>
    /* Styling khusus Login Glassmorphism */
    .login-container {
        min-height: 75vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .card-glass {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 25px;
        color: #2c3e50;
    }

    .card-header-glass {
        background: rgba(251, 128, 192, 0.2) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 25px 25px 0 0 !important;
        padding: 25px;
        color: #ffffff;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.1);
    }

    /* Input Field Transparan */
    .form-control-glass {
        background: rgba(255, 255, 255, 0.15) !important;
        border: 1px solid rgba(255, 255, 255, 0.3) !important;
        color: #2c3e50 !important;
        border-radius: 12px;
        padding: 12px;
    }

    .form-control-glass:focus {
        background: rgba(255, 255, 255, 0.25) !important;
        box-shadow: 0 0 15px rgba(153, 222, 214, 0.5);
        border-color: #99ded6 !important;
    }

    .form-control-glass::placeholder {
        color: rgba(44, 62, 80, 0.5);
    }

    /* Tombol Gradasi */
    .btn-gradasi {
        background: linear-gradient(45deg, #fb80c0, #99ded6);
        border: none;
        color: white;
        font-weight: 700;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        padding: 12px;
    }

    .btn-gradasi:hover {
        transform: scale(1.02);
        box-shadow: 0 10px 20px rgba(251, 128, 192, 0.3);
        color: white;
    }

    .link-registrasi {
        color: #ffffff;
        text-decoration: none;
        font-weight: 600;
        border-bottom: 2px solid #99ded6;
        transition: all 0.3s;
    }

    .link-registrasi:hover {
        color: #fb80c0;
        border-bottom-color: #fb80c0;
    }

    label {
        font-weight: 600;
        color: #ffffff;
        margin-bottom: 8px;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }

    /* Alert Custom */
    .alert-glass-success {
        background: rgba(153, 222, 214, 0.4);
        border: none;
        color: #1a4d46;
    }

    .alert-glass-danger {
        background: rgba(251, 128, 192, 0.4);
        border: none;
        color: #721c24;
    }
</style>

<div class="login-container">
    <div class="col-md-4">
        <div class="card card-glass shadow-lg">
            <div class="card-header card-header-glass text-center">
                <h4 class="mb-0">LOGIN APLIKASI</h4>
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-glass-success shadow-sm">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-glass-danger shadow-sm">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-4">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control form-control-glass" placeholder="Masukkan ID Anda" required>
                    </div>
                    <div class="mb-4">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control form-control-glass" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-gradasi w-100 rounded-pill mt-2">LOGIN MASUK</button>
                </form>

                <div class="mt-4 text-center">
                    <p class="text-white">Belum punya akun? <a href="{{ route('register') }}" class="link-registrasi">Registrasi Sekarang</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection