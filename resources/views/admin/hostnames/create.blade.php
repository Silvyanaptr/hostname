@extends('admin.layout') 

@section('content')
    <h2 style="color: #34495e; border-bottom: 3px solid #2ecc71; padding-bottom: 15px; margin-bottom: 30px;">
        New Hostname
    </h2>

    {{-- PESAN ERROR --}}
    @if (session('error'))
        <div style="background-color: #ffebee; color: #d32f2f; padding: 15px; border-left: 5px solid #f44336; margin-bottom: 20px; border-radius: 4px;">
            {{ session('error') }}
        </div>
    @endif

    {{-- FORM CONTAINER --}}
    <div style="background-color: #ffffff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); max-width: 600px;">
        <form method="POST" action="{{ route('admin.hostnames.store') }}">
            @csrf
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: bold; margin-bottom: 5px; color: #34495e;">Country Code (ID):</label>
                <input type="text" name="country_code" value="ID" readonly 
                       style="width: 100%; padding: 10px; border: 1px solid #ced4da; border-radius: 4px; background-color: #ecf0f1; cursor: not-allowed;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: bold; margin-bottom: 5px; color: #34495e;">Code (Nomor PC Otomatis):</label>
                {{-- Diasumsikan $newCode dikirim dari Controller --}}
                <input type="text" name="code" value="{{ old('code', $newCode ?? 'XXXXXX') }}" required
                       style="width: 100%; padding: 10px; border: 1px solid {{ $errors->has('code') ? '#e74c3c' : '#ced4da' }}; border-radius: 4px;">
                @error('code') <span style="color: #e74c3c; font-size: 14px; display: block; margin-top: 5px;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: bold; margin-bottom: 5px; color: #34495e;">User ID (Nama User):</label>
                <input type="text" name="user_id" value="{{ old('user_id') }}" required
                       style="width: 100%; padding: 10px; border: 1px solid {{ $errors->has('user_id') ? '#e74c3c' : '#ced4da' }}; border-radius: 4px;">
                @error('user_id') <span style="color: #e74c3c; font-size: 14px; display: block; margin-top: 5px;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: bold; margin-bottom: 5px; color: #34495e;">DGiPla Type (G/L):</label>
                <div style="display: flex; gap: 15px;">
                    @foreach ($dataOptions['dg_ipla_types'] as $type)
                        <label style="cursor: pointer;">
                            <input type="radio" name="dg_ipla_type" value="{{ $type }}" 
                                   {{ old('dg_ipla_type') == $type ? 'checked' : '' }} required> 
                            <span style="font-weight: normal;">{{ $type }}</span>
                        </label>
                    @endforeach
                </div>
                @error('dg_ipla_type') <span style="color: #e74c3c; font-size: 14px; display: block; margin-top: 5px;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: bold; margin-bottom: 5px; color: #34495e;">Location (10/20):</label>
                <select name="location_code" required
                        style="width: 100%; padding: 10px; border: 1px solid {{ $errors->has('location_code') ? '#e74c3c' : '#ced4da' }}; border-radius: 4px;">
                    <option value="">Pilih Lokasi</option>
                    @foreach ($dataOptions['location_codes'] as $loc)
                        <option value="{{ $loc }}" 
                                {{ old('location_code') == $loc ? 'selected' : '' }}>
                            {{ $loc == '10' ? '10 (PG)' : '20 (KRW)' }}
                        </option>
                    @endforeach
                </select>
                @error('location_code') <span style="color: #e74c3c; font-size: 14px; display: block; margin-top: 5px;">{{ $message }}</span> @enderror
            </div>
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: bold; margin-bottom: 5px; color: #34495e;">Department Code (Section):</label>
                <input type="text" name="department_code" value="{{ old('department_code') }}" required
                       style="width: 100%; padding: 10px; border: 1px solid {{ $errors->has('department_code') ? '#e74c3c' : '#ced4da' }}; border-radius: 4px;">
                @error('department_code') <span style="color: #e74c3c; font-size: 14px; display: block; margin-top: 5px;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; font-weight: bold; margin-bottom: 5px; color: #34495e;">PC Type (D/L):</label>
                <div style="display: flex; gap: 15px;">
                    @foreach ($dataOptions['pc_types'] as $type)
                        <label style="cursor: pointer;">
                            <input type="radio" name="pc_type" value="{{ $type }}" 
                                   {{ old('pc_type') == $type ? 'checked' : '' }} required> 
                            <span style="font-weight: normal;">{{ $type }}</span>
                        </label>
                    @endforeach
                </div>
                @error('pc_type') <span style="color: #e74c3c; font-size: 14px; display: block; margin-top: 5px;">{{ $message }}</span> @enderror
            </div>

            <div style="border-top: 1px solid #ecf0f1; padding-top: 20px;">
                <button type="submit" 
                        style="padding: 10px 20px; background-color: #2ecc71; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; transition: background-color 0.2s;">
                    Buat Hostname
                </button>
            </div>
        </form>
    </div>
@endsection