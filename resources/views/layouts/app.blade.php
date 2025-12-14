<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>TC Apps</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 70px;
        }
        .navbar-brand {
            font-weight: bold;
            letter-spacing: 1px;
        }
        /* Style tambahan untuk dropdown */
        .dropdown-item {
            padding: 10px 20px;
            transition: all 0.2s;
        }
        .dropdown-item:hover {
            background-color: #f8f9fa;
            padding-left: 25px;
        }
        .dropdown-divider {
            margin: 5px 0;

        .navbar-nav .nav-item .nav-link {
        display: flex; /* Menggunakan Flexbox untuk link */
        align-items: center; /* Menyusun item di tengah vertikal */
        /* Tambahkan jarak kecil antara ikon dan teks */
        gap: 5px; 
    }
    
    /* Memperbaiki alignment jika ada ikon yang terlalu besar/kecil */
    .navbar-nav .nav-item .nav-link i {
        line-height: 1; /* Mengatur tinggi baris ikon */
    }
        }
    </style>
</head>
<body>

    @php
        // Tentukan apakah user adalah Admin atau Manager untuk kondisional navbar
        $isAdminOrManager = Auth::check() && (strtolower(Auth::user()->role) === 'admin' || strtolower(Auth::user()->role) === 'manager');
    @endphp

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand text-primary" href="{{ url('/') }}">
                <i class="bi bi-cup-hot-fill"></i> TELKOM CAFE
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

        

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto">
                {{-- MENU KIRI (Dibuang karena akan digabung ke KANAN) --}}
                <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}">
                    <i class="bi bi-house-door"></i> Menu
                </a>
                </li>

                {{-- *** FITUR BARU: VISI & MISI *** --}}
        <li class="nav-item">
            <a class="nav-link" href="{{ route('visimisi') }}">
                <i class="bi bi-bullseye"></i> Visi Misi
            </a>
        </li>

                {{-- reservasi --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('reservasi.index') }}">
                        <i class="bi bi-calendar-check"></i> Reservasi
                    </a>
                </li>
                    @auth
                        {{-- TOMBOL KERANJANG --}}
                        <li class="nav-item">
                            <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                                <i class="bi bi-cart3"></i> Keranjang
                                {{-- Badge jumlah item (opsional, bisa ditambah nanti) --}}
                            </a>
                        </li>

                        {{-- DROPDOWN PROFIL USER --}}
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" 
                               class="nav-link dropdown-toggle fw-bold" 
                               href="#" 
                               role="button" 
                               data-bs-toggle="dropdown" 
                               aria-expanded="false">
                                <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                            </a>

                            {{-- ========== ISI DROPDOWN (INI YANG PENTING!) ========== --}}
                            <div class="dropdown-menu dropdown-menu-end shadow">
                                
                                {{-- 1. RIWAYAT PESANAN --}}
                                <a class="dropdown-item" href="{{ route('orders.index') }}">
                                    <i class="bi bi-bag-check text-primary"></i> Riwayat Pesanan
                                </a>

                                {{-- 2. RIWAYAT RESERVASI (BARU DITAMBAHKAN!) --}}
                                <a class="dropdown-item" href="{{ route('reservasi.history') }}">
                                    <i class="bi bi-calendar-check text-success"></i> Riwayat Reservasi
                                </a>

                                {{-- GARIS PEMISAH --}}
                                <div class="dropdown-divider"></div>

                                {{-- 3. LOGOUT --}}
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right"></i> Logout
                                    </button>
                                </form>

                            </div>
                        </li>
                    @else
                        {{-- TOMBOL LOGIN (untuk tamu) --}}
                        <li class="nav-item ms-2">
                            <a class="nav-link btn btn-primary text-white px-3 rounded-pill btn-sm" 
                               href="{{ route('login') }}" style="background-color: #007bff; border-color: #007bff;">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    {{-- KONTEN HALAMAN --}}
    <main class="py-4">
        @yield('content')
    </main>

    {{-- JAVASCRIPT BOOTSTRAP --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>