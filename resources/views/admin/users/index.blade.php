@extends('admin.layout')

@section('content')
    <h2 style="color: #34495e; border-bottom: 3px solid #3498db; padding-bottom: 15px; margin-bottom: 30px;">
        <i class="fa-solid fa-users"></i> Manajemen Akun Admin
    </h2>
    
    {{-- TOMBOL TAMBAH ADMIN --}}
    <div style="margin-bottom: 25px;">
        <a href="{{ route('admin.users.create') }}" 
           style="padding: 12px 20px; background-color: #2ecc71; color: white; text-decoration: none; border-radius: 6px; display: inline-block; font-weight: bold; box-shadow: 0 4px 8px rgba(46, 204, 113, 0.3); transition: background-color 0.2s;">
            <i class="fa-solid fa-square-plus"></i> Tambah Admin Baru
        </a>
    </div>

    {{-- PESAN SUKSES/ERROR --}}
    @if (session('success'))
        <div style="background-color: #e8f5e9; color: #388e3c; padding: 15px; border-left: 5px solid #4caf50; margin-bottom: 20px; border-radius: 4px;">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div style="background-color: #fce4e4; color: #c62828; padding: 15px; border-left: 5px solid #c62828; margin-bottom: 20px; border-radius: 4px;">
            {{ session('error') }}
        </div>
    @endif

    {{-- TABEL DAFTAR ADMIN --}}
    <div style="overflow-x: auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #3498db; color: white;">
                    <th style="padding: 15px; width: 5%; text-align: center;">ID</th>
                    <th style="padding: 15px; width: 30%; text-align: left;">Nama Lengkap</th>
                    <th style="padding: 15px; width: 30%; text-align: left;">Email</th>
                    <th style="padding: 15px; width: 15%; text-align: center;">Terdaftar Sejak</th>
                    <th style="padding: 15px; width: 20%; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($admins as $admin)
                    <tr style="border-bottom: 1px solid #ecf0f1;">
                        <td style="padding: 12px; text-align: center; color: #7f8c8d;">{{ $admin->id }}</td>
                        <td style="padding: 12px; font-weight: bold; color: #34495e;">{{ $admin->name }}</td>
                        <td style="padding: 12px; color: #2980b9;">{{ $admin->email }}</td>
                        <td style="padding: 12px; text-align: center;">{{ $admin->created_at->format('Y-m-d') }}</td>
                        <td style="padding: 12px; text-align: center; white-space: nowrap;">
                            
                            {{-- Edit Button --}}
                            <a href="{{ route('admin.users.edit', $admin) }}" 
                               style="padding: 7px 14px; background-color: #f1c40f; color: white; text-decoration: none; border-radius: 4px; margin-right: 5px; font-size: 14px; transition: background-color 0.2s;">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                            
                            {{-- Delete Button (Trigger Modal) --}}
                            @if (auth()->id() != $admin->id) 
                                <button type="button" 
                                        class="delete-btn" 
                                        data-name="{{ $admin->name }}" 
                                        data-url="{{ route('admin.users.destroy', $admin) }}"
                                        style="padding: 7px 14px; background-color: #e74c3c; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; transition: background-color 0.2s;">
                                    <i class="fa fa-trash"></i> Hapus
                                </button>
                            @else
                                <button disabled style="padding: 7px 14px; background-color: #bdc3c7; color: #7f8c8d; border: none; border-radius: 4px; font-size: 14px; cursor: not-allowed;">
                                    Akun Anda
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 20px; text-align: center; color: #95a5a6; background-color: #fcfcfc;">
                            <p style="margin-bottom: 0;">Tidak ada Admin yang terdaftar.</p>
                            <a href="{{ route('admin.users.create') }}" style="color: #3498db; text-decoration: none; font-weight: bold;">Klik di sini untuk menambahkannya.</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div style="margin-top: 25px; text-align: center;">
        {{ $admins->links() }}
    </div>

    {{-- =============================================== --}}
    {{-- MODAL KONFIRMASI HAPUS (CUSTOM HTML/CSS/JS) --}}
    {{-- =============================================== --}}
    <div id="deleteModal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.6); backdrop-filter: blur(2px);">
        <div style="background-color: #ffffff; margin: 15% auto; padding: 30px; border: none; width: 90%; max-width: 400px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
            <h3 style="margin-top: 0; color: #e74c3c; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                <i class="fa-solid fa-triangle-exclamation"></i> Konfirmasi Penghapusan
            </h3>
            
            <p>Apakah Anda yakin ingin menghapus admin <strong id="adminNamePlaceholder" style="color: #34495e;">[NAMA ADMIN]</strong>?</p>
            <p style="color: #c0392b; font-weight: bold; background-color: #fce4e4; padding: 8px; border-radius: 4px;">
                Tindakan ini tidak dapat dibatalkan!
            </p>
            
            <div style="text-align: right; margin-top: 25px;">
                <button id="closeModalBtn" type="button" 
                        style="padding: 10px 15px; background-color: #95a5a6; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; transition: background-color 0.2s;">
                    Batal
                </button>
                <button id="confirmDeleteBtn" type="button" 
                        style="padding: 10px 15px; background-color: #e74c3c; color: white; border: none; border-radius: 6px; cursor: pointer; margin-left: 10px; font-weight: bold; transition: background-color 0.2s; box-shadow: 0 4px 8px rgba(231, 76, 60, 0.3);">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
    
    <!-- Form tersembunyi yang akan disubmit oleh JavaScript -->
    <form id="deleteForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('deleteModal');
            const closeModalBtn = document.getElementById('closeModalBtn');
            const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
            const deleteForm = document.getElementById('deleteForm');
            const adminNamePlaceholder = document.getElementById('adminNamePlaceholder');

            // 1. Tampilkan Modal saat tombol Hapus diklik
            document.querySelectorAll('.delete-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const adminName = this.getAttribute('data-name');
                    const deleteUrl = this.getAttribute('data-url');
                    
                    // Isi placeholder nama di modal
                    adminNamePlaceholder.textContent = adminName;
                    
                    // Atur aksi form tersembunyi
                    deleteForm.setAttribute('action', deleteUrl);
                    
                    modal.style.display = 'block';
                });
            });

            // 2. Tutup Modal (via tombol Batal)
            closeModalBtn.addEventListener('click', function() {
                modal.style.display = 'none';
            });

            // 3. Konfirmasi Hapus (Submit Form)
            confirmDeleteBtn.addEventListener('click', function() {
                // Submit form tersembunyi
                deleteForm.submit();
            });

            // 4. Tutup modal jika user klik di luar kotak (backdrop)
            window.addEventListener('click', function(event) {
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });
        });
    </script>
@endsection