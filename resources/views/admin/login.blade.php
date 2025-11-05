<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔒 Login Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* =================================== */
        /* MINIMALIST & CLEAN STYLE */
        /* =================================== */
        :root {
            --bg-texture-base: #f7f9fb; /* Warna dasar tekstur */
            --bg-texture-dot: #e0e6eb; /* Warna titik/tekstur */
            --card-white: #ffffff; 
            --accent-color: #3498db; /* Biru Laut yang Profesional */
            --accent-hover: #2980b9; 
            --text-dark: #333d47; 
            --shadow-soft: 0 10px 30px rgba(0, 0, 0, 0.08);
            --error-bg: #ffebee;
            --error-text: #e74c3c;
        }

        body {
            font-family: 'Poppins', sans-serif; 
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: var(--text-dark);
            
            /* ---- BAGIAN YANG DIUBAH: BACKGROUND TEKSTUR DOTS ---- */
            background-color: var(--bg-texture-base);
            /* Membuat pola titik-titik halus */
            background-image: radial-gradient(var(--bg-texture-dot) 0.5px, transparent 0.5px);
            background-size: 15px 15px;
            /* Pola ini memberikan kedalaman tanpa mengganggu fokus */
        }

        /* Container Card Login (Clean & Floating) */
        .login-container {
            background: var(--card-white);
            padding: 45px 40px;
            border-radius: 15px;
            width: 100%;
            max-width: 380px;
            text-align: center;
            box-shadow: var(--shadow-soft); 
            border: 1px solid #e0e6eb; 
            transition: transform 0.3s;
        }

        .login-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        }

        /* Judul */
        h1 {
            color: var(--text-dark);
            margin-bottom: 35px;
            font-size: 26px;
            font-weight: 600;
            letter-spacing: 0.5px;
            padding-bottom: 10px;
            display: inline-block;
            border-bottom: 3px solid var(--accent-color);
        }
        
        /* Grup Input */
        .input-group {
            position: relative;
            margin-bottom: 25px;
        }
        
        /* Ikon */
        .input-group i {
            position: absolute;
            left: 18px; 
            top: 50%;
            transform: translateY(-50%);
            color: #95a5a6;
            font-size: 16px;
            transition: color 0.3s;
        }

        /* Input Fields (Clean) */
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 16px 15px 16px 50px; 
            border: 1px solid #c9d2db;
            border-radius: 10px; 
            box-sizing: border-box;
            font-size: 16px;
            color: var(--text-dark);
            background-color: #fafafa;
            transition: all 0.3s ease;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: var(--accent-color); 
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
            background-color: var(--card-white);
        }
        
        /* Ikon saat input fokus */
        .input-group input:focus + i {
            color: var(--accent-color); 
        }

        /* Tombol Login (Penuh Warna Aksen) */
        button[type="submit"] {
            width: 100%;
            padding: 16px;
            background-color: var(--accent-color);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            letter-spacing: 1px;
            margin-top: 15px;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
            transition: all 0.3s ease;
        }

        button[type="submit"]:hover {
            background-color: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.5);
        }

        button[type="submit"]:active {
            transform: translateY(1px);
        }

        /* Pesan Error Styling (Aksen Merah Lembut) */
        .error-message {
            color: var(--error-text);
            margin-bottom: 25px;
            text-align: left;
            padding: 15px;
            border-radius: 8px;
            background-color: var(--error-bg);
            border-left: 5px solid var(--error-text);
            font-size: 0.95em;
            font-weight: 500;
        }
        .error-message p {
            margin: 0;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1 style="color: #4a5568;">
            <i class="fas fa-user-shield" style="margin-right: 10px; color: var(--accent-color);"></i> 
            Admin Login Panel
        </h1>
        
        @if ($errors->any())
            <div class="error-message">
                <p>⚠️ Login Gagal</p>
                @foreach ($errors->all() as $error)
                    <p style="margin-top: 5px;">{{ $error }}</p>
                @endforeach
            </div>
        @endif
        
        <form method="POST" action="{{ route('admin.login') }}">
            @csrf
            
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" required placeholder="Alamat Email">
            </div>
            
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" required placeholder="Kata Sandi">
            </div>
            
            <button type="submit">MASUK</button>
        </form>
    </div>
</body>
</html>