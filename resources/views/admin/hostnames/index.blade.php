@extends('admin.layout')

@section('content')
    <h2 style="color: #34495e; border-bottom: 3px solid #3498db; padding-bottom: 15px; margin-bottom: 30px;">
        Daftar Hostname Terdaftar
    </h2>
    
    {{-- TOMBOL TAMBAH HOSTNAME --}}
    <div style="margin-bottom: 25px;">
        <a href="{{ route('admin.hostnames.create') }}" 
           style="padding: 12px 20px; background-color: #2ecc71; color: white; text-decoration: none; border-radius: 6px; display: inline-block; font-weight: bold; box-shadow: 0 4px 8px rgba(46, 204, 113, 0.3); transition: background-color 0.2s;">
            + Tambah Hostname Baru
        </a>
    </div>
    
    {{-- PESAN SUKSES/ERROR --}}
    @if (session('success'))
        <div style="background-color: #e8f5e9; color: #388e3c; padding: 15px; border-left: 5px solid #4caf50; margin-bottom: 20px; border-radius: 4px;">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div style="background-color: #ffebee; color: #d32f2f; padding: 15px; border-left: 5px solid #f44336; margin-bottom: 20px; border-radius: 4px;">
            {{ session('error') }}
        </div>
    @endif
    
    {{-- TABEL HOSTNAME --}}
    <div style="overflow-x: auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #3498db; color: white;">
                    <th style="padding: 15px; width: 15%; text-align: left;">ID PC</th>
                    <th style="padding: 15px; width: 35%; text-align: left;">Hostname</th>
                    <th style="padding: 15px; width: 20%; text-align: left;">User ID</th>
                    <th style="padding: 15px; width: 30%; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($hostnames as $hostname)
                    <tr style="border-bottom: 1px solid #ecf0f1;">
                        {{-- ID PC: HANYA TAMPILAN --}}
                        <td style="padding: 12px; font-weight: bold; color: #34495e;">{{ $hostname->short_id }}</td>
                        
                        {{-- Hostname: HANYA TAMPILAN --}}
                        <td style="padding: 12px; color: #2980b9;">{{ $hostname->compact_hostname }}</td>
                        
                        {{-- User ID: HANYA TAMPILAN --}}
                        <td style="padding: 12px; color: #7f8c8d;">{{ $hostname->user_id }}</td>
                        
                        {{-- KOLOM AKSI (Hanya tombol yang memiliki aksi) --}}
                        <td style="padding: 12px; text-align: center; white-space: nowrap;">
                            
                            {{-- TOMBOL DETAIL (Modal, memanggil JS) --}}
                            <button 
                                onclick="showHostnameDetail(
                                    '{{ $hostname->short_id }}',
                                    '{{ $hostname->full_hostname }}',
                                    '{{ $hostname->compact_hostname }}',
                                    '{{ $hostname->user_id }}',
                                    '{{ $hostname->location_code }}',
                                    '{{ $hostname->department_code }}',
                                    '{{ $hostname->pc_type }}'
                                )" 
                                style="padding: 7px 14px; background-color: #f1c40f; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 5px; font-size: 14px; transition: background-color 0.2s;"
                            >
                                Detail
                            </button>
                            
                            {{-- TOMBOL CHANGE (Link ke Edit) --}}
                            <a href="{{ route('admin.hostnames.edit', $hostname) }}" 
                               style="padding: 7px 14px; background-color: #3498db; color: white; text-decoration: none; border-radius: 4px; margin-right: 5px; font-size: 14px; transition: background-color 0.2s;">
                                Change
                            </a>
                            
                            {{-- TOMBOL HAPUS (GANTI KE FUNGSI JS KUSTOM) --}}
                            <form id="delete-form-{{ $hostname->id }}" 
                                  action="{{ route('admin.hostnames.destroy', $hostname) }}" 
                                  method="POST" 
                                  style="display: inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="button" 
                                        onclick="showDeleteConfirmation('{{ $hostname->id }}', '{{ $hostname->compact_hostname }}')" 
                                        style="padding: 7px 14px; background-color: #e74c3c; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; transition: background-color 0.2s;">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding: 20px; text-align: center; color: #95a5a6; background-color: #fcfcfc;">
                            Belum ada data hostname yang terdaftar.
                            <a href="{{ route('admin.hostnames.create') }}" style="color: #3498db; text-decoration: none; font-weight: bold;">Mulai di sini.</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div style="margin-top: 25px; text-align: center;">
        {{ $hostnames->links() }}
    </div>
    
    {{-- =================================== --}}
    {{-- MODAL HOSTNAME DETAIL (TIDAK BERUBAH) --}}
    {{-- =================================== --}}
    <div id="hostnameDetailModal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.6); justify-content: center; align-items: center;">
        {{-- ... Isi Modal Detail ... --}}
        <div style="background-color: #ffffff; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.3); width: 90%; max-width: 450px; position: relative; animation: slideDown 0.3s ease-out;">
            <span onclick="document.getElementById('hostnameDetailModal').style.display='none'" 
                  style="color: #aaa; float: right; font-size: 36px; font-weight: lighter; cursor: pointer; position: absolute; top: 10px; right: 20px;">&times;</span>
            <h3 style="color: #3498db; margin-top: 0; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px; margin-bottom: 20px;">
                <span id="modalTitle">Detail Hostname</span>
            </h3>
            <div style="line-height: 1.8;">
                <p style="margin: 5px 0;"><strong>ID PC:</strong> <span style="font-weight: bold; color: #2ecc71;" id="detail_short_id"></span></p>
                <p style="margin: 5px 0;"><strong>Hostname Lengkap:</strong> <span style="font-weight: bold; color: #34495e;" id="detail_full_hostname"></span></p>
                <p style="margin: 5px 0;"><strong>Hostname:</strong> <span id="detail_compact_hostname"></span></p>
                <p style="margin: 5px 0;"><strong>User ID:</strong> <span id="detail_user_id"></span></p>
                <p style="margin: 5px 0;"><strong>Lokasi (10/20):</strong> <span id="detail_location_code"></span></p>
                <p style="margin: 5px 0;"><strong>Departemen (Section):</strong> <span id="detail_department_code"></span></p>
                <p style="margin: 5px 0;"><strong>Tipe PC (D/L):</strong> <span id="detail_pc_type"></span></p>
            </div>
            <button onclick="document.getElementById('hostnameDetailModal').style.display='none'" 
                    style="margin-top: 25px; padding: 10px 20px; background-color: #95a5a6; color: white; border: none; border-radius: 4px; cursor: pointer; transition: background-color 0.2s;">
                Tutup
            </button>
        </div>
    </div>

    {{-- =================================== --}}
    {{-- MODAL KONFIRMASI HAPUS BARU (KUSTOM) --}}
    {{-- =================================== --}}
    <div id="deleteConfirmationModal" style="display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4); justify-content: center; align-items: center;">
        
        <div style="background-color: #ffffff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.2); width: 90%; max-width: 380px; text-align: center;">
            
            <h4 style="color: #e74c3c; margin-top: 0; border-bottom: 2px solid #f9dedc; padding-bottom: 15px; margin-bottom: 20px; font-size: 1.2em;">
                Konfirmasi Penghapusan
            </h4>
            
            <p id="deleteMessage" style="margin-bottom: 25px; color: #34495e;">
                Anda yakin ingin menghapus hostname {{ $hostname->compact_hostname }} ini? Aksi ini tidak dapat dibatalkan.
            </p>
            
            <div style="justify-content: space-around;">
                <button onclick="document.getElementById('deleteConfirmationModal').style.display='none'" 
                        style="padding: 10px 25px; background-color: #95a5a6; color: white; border: none; border-radius: 4px; cursor: pointer; transition: background-color 0.2s;">
                    Batal
                </button>
                
                <button id="confirmDeleteButton" 
                        style="padding: 10px 25px; background-color: #e74c3c; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; transition: background-color 0.2s;">
                    Hapus Permanen
                </button>
            </div>
            
        </div>
    </div>
    
    {{-- =================================== --}}
    {{-- JAVASCRIPT UNTUK MODAL & KONFIRMASI --}}
    {{-- =================================== --}}
    <script>
        // Fungsi untuk Modal Detail (Tidak Berubah)
        function showHostnameDetail(shortId, fullHostname, compactHostname, userId, locationCode, departmentCode, pcType) {
            // ... (isi data dan tampilkan modal detail) ...
            document.getElementById('modalTitle').innerText = 'Detail Hostname: ' + shortId;
            document.getElementById('detail_short_id').innerText = shortId;
            document.getElementById('detail_full_hostname').innerText = fullHostname;
            document.getElementById('detail_compact_hostname').innerText = compactHostname;
            document.getElementById('detail_user_id').innerText = userId;
            document.getElementById('detail_location_code').innerText = locationCode + (locationCode == '10' ? ' (PG)' : ' (KRW)');
            document.getElementById('detail_department_code').innerText = departmentCode;
            document.getElementById('detail_pc_type').innerText = pcType;
            document.getElementById('hostnameDetailModal').style.display = 'flex';
        }
        
        // FUNGSI BARU: Menampilkan Modal Konfirmasi Hapus
        function showDeleteConfirmation(hostnameId, hostnameName) {
            const modal = document.getElementById('deleteConfirmationModal');
            const message = document.getElementById('deleteMessage');
            const confirmButton = document.getElementById('confirmDeleteButton');

            // 1. Isi pesan dengan nama hostname yang akan dihapus
            message.innerHTML = `Anda yakin ingin menghapus hostname **<span style="color:#e74c3c;">${hostnameName}</span>** ini? Aksi ini tidak dapat dibatalkan.`;

            // 2. Set action pada tombol konfirmasi agar men-submit form yang benar
            confirmButton.onclick = function() {
                document.getElementById(`delete-form-${hostnameId}`).submit();
            };

            // 3. Tampilkan modal
            modal.style.display = 'flex';
        }
    </script>
@endsection