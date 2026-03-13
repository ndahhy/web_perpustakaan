<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Variabel Warna Pastel */
        :root {
            --pink-pastel: #fb80c0;
            --hijau-pastel: #99ded6;
            --gradasi: linear-gradient(135deg, #fb80c0 0%, #99ded6 100%);
        }

        body {
            /* Background gradasi penuh tanpa warna putih */
            background: var(--gradasi) fixed !important;
            color: #2c3e50;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Navbar Transparan (Glassmorphism) */
        .navbar {
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: 1px;
            color: #ffffff !important;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.1);
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            margin: 0 5px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: #ffffff !important;
            transform: translateY(-2px);
        }

        /* Tombol Logout */
        .btn-logout {
            background: rgba(251, 128, 192, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.4);
            color: white;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-logout:hover {
            background: #fb80c0;
            color: white;
            border-color: white;
        }

        /* Container Konten Utama */
        .main-content-card {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
            margin-bottom: 50px;
        }

        /* Responsivitas Navbar Toggler */
        .navbar-toggler {
            border: none;
            background: rgba(255,255,255,0.2);
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Perpustakaan Digital</a>
            @auth
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="/dashboard">Dashboard</a></li>
                    
                    <li class="nav-item"><a class="nav-link" href="/buku">Daftar Buku</a></li>
                    
                    @if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas')
                    <li class="nav-item"><a class="nav-link" href="/kategori">Kategori Buku</a></li>
                    <li class="nav-item"><a class="nav-link" href="/laporan">Laporan</a></li>
                    @endif

                    <li class="nav-item"><a class="nav-link" href="/peminjaman">Peminjaman</a></li>

                    @if(auth()->user()->role == 'peminjam')
                    <li class="nav-item"><a class="nav-link" href="/koleksi">Koleksi Pribadi</a></li>
                    @endif
                </ul>
                <form action="{{ route('logout') }}" method="POST" class="d-flex">
                    @csrf
                    <button class="btn btn-danger btn-sm" type="submit">Logout</button>
                </form>
            </div>
            @endauth
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>