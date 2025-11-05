<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HostMan | PT DNP INDONESIA</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        /* BASE & TYPOGRAPHY */
        body { 
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /* Font lebih modern */
            margin: 0; 
            min-height: 100vh;
            background-color: #f4f6f9; /* Warna latar lebih terang dan bersih */
        }
        
        /* 1. SIDEBAR (Fixed & Polished) */
        .sidebar { 
            width: 250px; /* Lebar ditambah untuk kesan premium */
            background: #1e3a5f; /* Dark Navy Blue (Lebih profesional dari charcoal) */
            color: white; 
            padding: 30px 0; /* Padding vertikal yang rata */
            position: fixed; 
            top: 0; 
            left: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 4px 0 10px rgba(0,0,0,0.2); /* Shadow lebih kuat */
        }
        
        /* Sidebar Header (Logo/Title) */
        .sidebar-header {
            text-align: center;
            padding: 0 20px 25px;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .sidebar-header h3 {
            font-size: 1.6em;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #ffcc00; /* Warna Emas untuk Aksen */
            margin: 0;
        }

        /* Sidebar Links */
        .sidebar-nav {
            list-style: none;
            padding: 0 20px;
        }
        .sidebar-nav li {
            margin-bottom: 8px;
        }
        .sidebar-nav a { 
            color: #b0c4de; /* Light gray-blue */
            text-decoration: none; 
            display: flex;
            align-items: center;
            padding: 12px 15px; 
            border-radius: 8px; /* Sudut lebih membulat */
            transition: background-color 0.2s, color 0.2s;
            font-size: 0.95em;
        }
        .sidebar-nav a:hover {
            color: white;
            background-color: #2c4c74; /* Warna sedikit lebih terang saat hover */
        }
        
        /* Ikon */
        .sidebar-nav i {
            margin-right: 15px;
            width: 20px; /* Lebar tetap agar teks rapi */
            text-align: center;
        }

        /* Style untuk link yang sedang aktif */
        .sidebar-nav a.active { 
            color: white;
            background-color: #3498db; /* Blue cerah sebagai penanda utama */
            font-weight: 600;
            box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
        }
        
        /* Tombol Logout */
        .logout-container {
            padding: 0 20px;
            margin-top: 80px; /* Jarak lebih jauh dari menu */
        }
        .logout-container button {
            background-color: #e74c3c; /* Merah */
            color: white;
            border: none;
            padding: 12px 15px;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            text-align: center;
            font-weight: bold;
            font-size: 1em;
            transition: background-color 0.2s, transform 0.1s;
        }
        .logout-container button:hover {
            background-color: #c0392b;
            transform: translateY(-2px); 
        }
        
        /* 2. WRAPPER UTAMA (Mengkompensasi lebar sidebar) */
        .main-wrapper {
            margin-left: 250px; /* Sesuai lebar sidebar */
            width: calc(100% - 250px);
        }

        /* 3. CONTENT */
        .content { 
            padding: 30px;
            min-height: 100vh;
        }
    </style>
</head>
<body>
    
    <div class="sidebar">
        
        <div class="sidebar-header">
            <h3>HOSTNAME DNP</h3>
        </div>

        <ul class="sidebar-nav">
            <li>
                <a href="{{ route('admin.dashboard') }}" 
                   class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                   <i class="fa-solid fa-gauge-high"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.hostnames.index') }}" 
                   class="{{ (request()->routeIs('admin.hostnames.index') || (request()->routeIs('admin.hostnames.edit') || request()->routeIs('admin.hostnames.show')) ) ? 'active' : '' }}">
                   <i class="fa-solid fa-list-check"></i> Data Hostname
                </a>
            </li>
            <li>
                <a href="{{ route('admin.hostnames.create') }}" 
                   class="{{ request()->routeIs('admin.hostnames.create') ? 'active' : '' }}">
                   <i class="fa-solid fa-square-plus"></i> Tambah Baru
                </a>
            </li>
            <li>
                <a href="{{ route('admin.users.index') }}" 
                   class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                   <i class="fa-solid fa-user-gear"></i> Manajemen Admin
                </a>
            </li>
        </ul>

        <div class="logout-container">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="main-wrapper">
        <div class="content">
            {{-- Isi konten halaman akan muncul di sini --}}
            @yield('content') 
        </div>
    </div>

</body>
</html>