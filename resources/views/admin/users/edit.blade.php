@extends('admin.layout')

@section('content')
    <div style="max-width: 700px; margin: 0 auto;">
        <h2 style="color: #34495e; border-bottom: 3px solid #3498db; padding-bottom: 15px; margin-bottom: 30px;">
            <i class="fa-solid fa-user-pen"></i> Edit Admin: {{ $user->name }}
        </h2>

        {{-- KARTU FORMULIR --}}
        <div style="background-color: #ffffff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            
            {{-- Form akan POST ke method UPDATE di controller --}}
            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf
                {{-- Method PUT/PATCH diperlukan untuk resource route update --}}
                @method('PUT') 

                {{-- NAMA LENGKAP --}}
                <div style="margin-bottom: 20px;">
                    <label for="name" style="display: block; margin-bottom: 8px; font-weight: bold; color: #34495e;">Nama Lengkap</label>
                    <input type="text" id="name" name="name" 
                           value="{{ old('name', $user->name) }}"
                           style="width: 100%; padding: 12px; border: 1px solid {{ $errors->has('name') ? '#e74c3c' : '#bdc3c7' }}; border-radius: 6px; box-sizing: border-box; font-size: 16px;">
                    @error('name')
                        <p style="color: #e74c3c; font-size: 13px; margin-top: 5px;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- EMAIL --}}
                <div style="margin-bottom: 20px;">
                    <label for="email" style="display: block; margin-bottom: 8px; font-weight: bold; color: #34495e;">Email</label>
                    <input type="email" id="email" name="email" 
                           value="{{ old('email', $user->email) }}"
                           style="width: 100%; padding: 12px; border: 1px solid {{ $errors->has('email') ? '#e74c3c' : '#bdc3c7' }}; border-radius: 6px; box-sizing: border-box; font-size: 16px;">
                    @error('email')
                        <p style="color: #e74c3c; font-size: 13px; margin-top: 5px;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Divider Password --}}
                <h4 style="color: #34495e; border-bottom: 1px dashed #bdc3c7; padding-bottom: 10px; margin-top: 40px; margin-bottom: 20px;">
                    Ubah Password (Kosongkan jika tidak diubah)
                </h4>

                {{-- PASSWORD --}}
                <div style="margin-bottom: 20px;">
                    <label for="password" style="display: block; margin-bottom: 8px; font-weight: bold; color: #34495e;">Password Baru</label>
                    <input type="password" id="password" name="password" 
                           style="width: 100%; padding: 12px; border: 1px solid {{ $errors->has('password') ? '#e74c3c' : '#bdc3c7' }}; border-radius: 6px; box-sizing: border-box; font-size: 16px;">
                    @error('password')
                        <p style="color: #e74c3c; font-size: 13px; margin-top: 5px;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- KONFIRMASI PASSWORD --}}
                <div style="margin-bottom: 30px;">
                    <label for="password_confirmation" style="display: block; margin-bottom: 8px; font-weight: bold; color: #34495e;">Konfirmasi Password Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" 
                           style="width: 100%; padding: 12px; border: 1px solid #bdc3c7; border-radius: 6px; box-sizing: border-box; font-size: 16px;">
                </div>

                {{-- TOMBOL AKSI --}}
                <div style="display: flex; gap: 10px;">
                    <button type="submit" 
                            style="padding: 12px 20px; background-color: #3498db; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3); transition: background-color 0.2s;">
                        <i class="fa-solid fa-save"></i> Simpan Perubahan
                    </button>
                    
                    <a href="{{ route('admin.users.index') }}" 
                       style="padding: 12px 20px; background-color: #95a5a6; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; transition: background-color 0.2s;">
                       <i class="fa-solid fa-arrow-left"></i> Batal
                    </a>
                </div>
            </form>

        </div>
    </div>
@endsection