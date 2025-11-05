@extends('admin.layout')

@section('content')
    <h2 style="color: #34495e; border-bottom: 3px solid #3498db; padding-bottom: 15px; margin-bottom: 30px;">
        Dashboard Sistem Manajemen Hostname
    </h2>

    {{-- =================================== --}}
    {{-- WIDGETS STATISTIK (HIGHLIGHT CARDS) --}}
    {{-- =================================== --}}
    <div style="display: flex; gap: 25px; margin-bottom: 40px; flex-wrap: wrap;">
        
        {{-- Widget 1: Total Hostname (Link ke Semua Daftar) --}}
        <a href="{{ route('admin.hostnames.index') }}" 
           style="text-decoration: none; flex: 1; min-width: 250px; background-color: #3498db; color: white; border-radius: 10px; padding: 25px; box-shadow: 0 8px 15px rgba(52, 152, 219, 0.4); transition: transform 0.3s;">
            <div style="font-size: 16px; opacity: 0.8; margin-bottom: 5px;">TOTAL HOSTNAME TERDAFTAR</div>
            <h1 style="font-size: 48px; margin: 0;">
                {{ $totalHostnames ?? 0 }}
            </h1>
        </a>

        {{-- Widget 2: Desktop (Link ke Daftar yang difilter tipe 'D') --}}
        <a href="{{ route('admin.hostnames.index', ['type' => 'D']) }}"
           style="text-decoration: none; flex: 1; min-width: 200px; background-color: #2ecc71; color: white; border-radius: 10px; padding: 25px; box-shadow: 0 8px 15px rgba(46, 204, 113, 0.4); transition: transform 0.3s;">
            <div style="font-size: 16px; opacity: 0.8; margin-bottom: 5px;">DESKTOP (D)</div>
            <h1 style="font-size: 48px; margin: 0;">
                {{ $pcTypeCounts['D'] ?? 0 }}
            </h1>
        </a>
        
        {{-- Widget 3: Laptop (Link ke Daftar yang difilter tipe 'L') --}}
        <a href="{{ route('admin.hostnames.index', ['type' => 'L']) }}"
           style="text-decoration: none; flex: 1; min-width: 200px; background-color: #f1c40f; color: #34495e; border-radius: 10px; padding: 25px; box-shadow: 0 8px 15px rgba(241, 196, 15, 0.4); transition: transform 0.3s;">
            <div style="font-size: 16px; opacity: 0.8; margin-bottom: 5px;">LAPTOP (L)</div>
            <h1 style="font-size: 48px; margin: 0;">
                {{ $pcTypeCounts['L'] ?? 0 }}
            </h1>
        </a>
        
    </div>
    
    {{-- =================================== --}}
    {{-- HOSTNAME TERBARU & AKSES CEPAT --}}
    {{-- =================================== --}}
    <div style="display: flex; gap: 30px; flex-wrap: wrap;">
        
        {{-- Bagian Kiri (Lebih Dominan): 5 Hostname Terbaru --}}
        <div style="flex: 2; min-width: 400px; background-color: #ffffff; border-radius: 10px; padding: 25px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; color: #34495e; border-bottom: 2px solid #ecf0f1; padding-bottom: 15px; margin-bottom: 15px;">
                Hostname Terbaru 
                <a href="{{ route('admin.hostnames.index') }}" style="float: right; font-size: 14px; text-decoration: none; color: #3498db;">Lihat Semua &rarr;</a>
            </h3>
            
            <ul style="list-style: none; padding: 0;">
                @forelse ($latestHostnames as $hostname)
                    <li style="margin-bottom: 10px; padding: 12px; background-color: #f9f9f9; border-radius: 5px; border-left: 5px solid #3498db;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <strong style="color: #34495e;">{{ $hostname->short_id }}</strong> 
                                <span style="font-size: 14px; color: #7f8c8d;">({{ $hostname->compact_hostname }})</span>
                            </div>
                            <div>
                                <a href="{{ route('admin.hostnames.edit', $hostname) }}" style="color: #2980b9; text-decoration: none; font-weight: bold;">Ubah</a>
                            </div>
                        </div>
                        <div style="font-size: 12px; color: #95a5a6; margin-top: 5px;">
                            User ID: {{ $hostname->user_id }} | Dibuat: {{ $hostname->created_at->format('Y-m-d H:i') }}
                        </div>
                    </li>
                @empty
                    <li style="color: #95a5a6; padding: 10px;">Belum ada data hostname yang direkam.</li>
                @endforelse
            </ul>
        </div>
        
        {{-- Bagian Kanan: Akses Cepat (Action Panel) --}}
        <div style="flex: 1; min-width: 250px; background-color: #ecf0f1; border-radius: 10px; padding: 25px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
            <h3 style="margin-top: 0; color: #34495e; border-bottom: 2px solid #bdc3c7; padding-bottom: 15px; margin-bottom: 20px;">
                Panel Aksi Cepat
            </h3>

            {{-- New Hostname --}}
            <a href="{{ route('admin.hostnames.create') }}" 
               style="display: block; margin-bottom: 15px; padding: 15px; background-color: #27ae60; color: white; text-align: center; text-decoration: none; border-radius: 6px; font-weight: bold; transition: background-color 0.2s;">
                + Tambah Hostname Baru
            </a>

            {{-- List Hostname --}}
            <a href="{{ route('admin.hostnames.index') }}" 
               style="display: block; margin-bottom: 15px; padding: 15px; background-color: #e67e22; color: white; text-align: center; text-decoration: none; border-radius: 6px; font-weight: bold; transition: background-color 0.2s;">
                Manajemen Daftar (Edit & Hapus)
            </a>
            
            {{-- Info --}}
            <p style="font-size: 14px; color: #7f8c8d; border-top: 1px dotted #ccc; padding-top: 15px; text-align: center;">
                Gunakan panel ini untuk navigasi utama.
            </p>
        </div>
    </div>
    
@endsection