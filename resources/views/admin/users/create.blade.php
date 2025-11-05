@extends('admin.layout')

@section('content')
    <div style="max-width: 550px; margin: 0 auto;">
        <h2 style="color: #34495e; border-bottom: 3px solid #3498db; padding-bottom: 15px; margin-bottom: 30px;">
            <i class="fa-solid fa-square-plus"></i> Tambah Admin Baru
        </h2>

        {{-- Pesan Error Global --}}
        @if (session('error'))
            <div style="background-color: #fce4e4; color: #c62828; padding: 15px; border: 1px solid #c62828; border-radius: 4px; margin-bottom: 15px;">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.users.store') }}" method="POST" 
              style="padding: 30px; border: 1px solid #e0e0e0; border-radius: 8px; background-color: #ffffff; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
            @csrf

            {{-- Nama --}}
            <div style="margin-bottom: 20px;">
                <label for="name" style="display: block; margin-bottom: 8px; font-weight: bold; color: #34495e;">Nama Lengkap:</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required 
                       style="width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid {{ $errors->has('name') ? '#e74c3c' : '#bdc3c7' }}; border-radius: 4px;">
                @error('name')
                    <small style="color: #e74c3c; display: block; margin-top: 5px;">{{ $message }}</small>
                @enderror
            </div>

            {{-- Email --}}
            <div style="margin-bottom: 20px;">
                <label for="email" style="display: block; margin-bottom: 8px; font-weight: bold; color: #34495e;">Email:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required 
                       style="width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid {{ $errors->has('email') ? '#e74c3c' : '#bdc3c7' }}; border-radius: 4px;">
                @error('email')
                    <small style="color: #e74c3c; display: block; margin-top: 5px;">{{ $message }}</small>
                @enderror
            </div>

            {{-- Password (Dengan Ikon Mata) --}}
            <div style="margin-bottom: 20px;">
                <label for="password" style="display: block; margin-bottom: 8px; font-weight: bold; color: #34495e;">Password:</label>
                <div style="position: relative;">
                    <input type="password" id="password" name="password" required 
                           style="width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid {{ $errors->has('password') ? '#e74c3c' : '#bdc3c7' }}; border-radius: 4px;">
                    <i class="fa-solid fa-eye" id="togglePassword" data-target="password" 
                       style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #7f8c8d;"></i>
                </div>
                @error('password')
                    <small style="color: #e74c3c; display: block; margin-top: 5px;">{{ $message }}</small>
                @enderror
            </div>

            {{-- Konfirmasi Password (Dengan Ikon Mata) --}}
            <div style="margin-bottom: 30px;">
                <label for="password_confirmation" style="display: block; margin-bottom: 8px; font-weight: bold; color: #34495e;">Konfirmasi Password:</label>
                <div style="position: relative;">
                    <input type="password" id="password_confirmation" name="password_confirmation" required 
                           style="width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #bdc3c7; border-radius: 4px;">
                    <i class="fa-solid fa-eye" id="toggleConfirmPassword" data-target="password_confirmation"
                       style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #7f8c8d;"></i>
                </div>
            </div>

            {{-- TOMBOL AKSI --}}
            <div>
                <button type="submit" 
                        style="padding: 10px 15px; background-color: #2ecc71; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; transition: background-color 0.2s;">
                    <i class="fa-solid fa-user-plus"></i> Simpan Admin
                </button>
                <a href="{{ route('admin.users.index') }}" 
                   style="padding: 10px 15px; background-color: #95a5a6; color: white; text-decoration: none; border-radius: 4px; margin-left: 10px; font-weight: bold;">
                   <i class="fa-solid fa-arrow-left"></i> Batal
                </a>
            </div>
        </form>
    </div>

    {{-- ================================================= --}}
    {{-- SCRIPT JAVASCRIPT UNTUK FUNGSI SHOW/HIDE PASSWORD --}}
    {{-- ================================================= --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Pilih semua ikon mata (toggle)
            const toggles = document.querySelectorAll('[data-target]');

            toggles.forEach(toggle => {
                toggle.addEventListener('click', function () {
                    const targetId = this.getAttribute('data-target');
                    const passwordInput = document.getElementById(targetId);
                    
                    // Cek tipe input saat ini
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    
                    // Ubah tipe input
                    passwordInput.setAttribute('type', type);
                    
                    // Ganti ikon mata
                    this.classList.toggle('fa-eye-slash'); // Ikon mata tertutup
                    this.classList.toggle('fa-eye'); // Ikon mata terbuka
                });
            });
        });
    </script>
@endsection