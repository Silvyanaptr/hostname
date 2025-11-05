<?php

namespace App\Http\Controllers;

use App\Models\Hostname;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class HostnameController extends Controller
{
    // ===================================
    // DASHBOARD
    // ===================================
    public function dashboard()
    {
        $totalHostnames = Hostname::count();
        $latestHostnames = Hostname::latest()->take(5)->get();
        
        // Menghitung jumlah Desktop dan Laptop
        $pcTypeCounts = Hostname::select('pc_type', DB::raw('count(*) as total'))
                                ->groupBy('pc_type')
                                ->pluck('total', 'pc_type');

        // Pastikan 'D' dan 'L' ada, meskipun nilainya 0
        $pcTypeCounts = $pcTypeCounts->toArray();
        $pcTypeCounts['D'] = $pcTypeCounts['D'] ?? 0;
        $pcTypeCounts['L'] = $pcTypeCounts['L'] ?? 0;

        return view('admin.dashboard', compact('totalHostnames', 'latestHostnames', 'pcTypeCounts'));
    }

    // ===================================
    // LIST HOSTNAME (DENGAN FILTER TIPE PC)
    // ===================================
    public function index(Request $request)
    {
        // 1. Ambil filter dari URL (?type=D atau ?type=L)
        $filterType = $request->query('type'); 

        // 2. Mulai Query
        $hostnamesQuery = Hostname::orderBy('code', 'asc');

        // 3. Terapkan Filter
        $message = "Semua Hostname";
        $activeFilter = null;

        if (in_array($filterType, ['D', 'L'])) {
            $hostnamesQuery->where('pc_type', $filterType);
            $message = "Hostname Tipe: " . ($filterType == 'D' ? 'DESKTOP' : 'LAPTOP');
            $activeFilter = $filterType;
        }

        // 4. Eksekusi Query dan Paginate
        $hostnames = $hostnamesQuery->paginate(15)->appends(['type' => $filterType]);
        
        // Kirim data ke view index
        return view('admin.hostnames.index', compact('hostnames', 'message', 'activeFilter'));
    }

    // ===================================
    // TAMPILKAN FORM TAMBAH HOSTNAME
    // ===================================
    public function create()
    {
        // Otomatisasi Code (Nomor PC)
        $latestHostname = Hostname::latest('code')->first();
        $newCodeNumber = $latestHostname ? (int)$latestHostname->code + 1 : 1;
        $newCode = str_pad($newCodeNumber, 5, '0', STR_PAD_LEFT); 

        // Data pilihan untuk dropdown/radio button
        $dataOptions = [
            'country_codes' => ['ID'], 
            'dg_ipla_types' => ['G', 'L'], 
            'location_codes' => ['10', '20'], 
            'pc_types' => ['D', 'L'], 
        ];

        return view('admin.hostnames.create', compact('newCode', 'dataOptions'));
    }

    // ===================================
    // SIMPAN HOSTNAME BARU
    // ===================================
    public function store(Request $request)
    {
        // 1. Validasi Input
        $validatedData = $request->validate([
            'country_code' => ['required', 'in:ID'],
            'code' => ['required', 'digits:5', 'unique:hostnames,code'],
            'user_id' => ['required', 'string', 'max:255'],
            'dg_ipla_type' => ['required', 'in:G,L'],
            'location_code' => ['required', 'in:10,20'],
            'department_code' => ['required', 'string', 'max:255'],
            'pc_type' => ['required', 'in:D,L'],
        ]);

        // 2. Generate Hostname
        $shortId = strtoupper($validatedData['country_code'] . $validatedData['code']);
        // PENTING: Saya kembalikan kode compact_hostname di sini agar sesuai dengan logika update
        $compactHostname = strtoupper(
             $validatedData['dg_ipla_type'] . 
             $validatedData['location_code'] . 
             $validatedData['department_code'] . 
             $validatedData['pc_type']
         );
        $fullHostname = Hostname::generateFullHostname($validatedData);

        // VALIDASI KEUNIKAN
        if (Hostname::where('compact_hostname', $compactHostname)->exists()) {
            return back()->withInput()->with('error', "Hostname ringkas **{$compactHostname}** sudah digunakan. Cek G/L, Lokasi, Section, atau Tipe PC.");
        }
        
        if (Hostname::where('full_hostname', $fullHostname)->exists()) {
            return back()->withInput()->with('error', "Hostname lengkap **{$fullHostname}** sudah digunakan.");
        }


        // 3. Simpan Data
        Hostname::create(array_merge($validatedData, [
            'full_hostname' => $fullHostname,
            'short_id' => $shortId,
            'compact_hostname' => $compactHostname,
        ]));

        return redirect()->route('admin.hostnames.index')->with('success', 'Hostname baru berhasil ditambahkan!');
    }

    // ===================================
    // TAMPILKAN FORM UBAH HOSTNAME
    // ===================================
    public function edit(Hostname $hostname)
    {
        $dataOptions = [
            'country_codes' => ['ID'], 
            'dg_ipla_types' => ['G', 'L'], 
            'location_codes' => ['10', '20'], 
            'pc_types' => ['D', 'L'], 
        ];

        return view('admin.hostnames.edit', compact('hostname', 'dataOptions'));
    }

    // ===================================
    // UPDATE HOSTNAME
    // ===================================
    public function update(Request $request, Hostname $hostname)
    {
        // 1. Validasi Input
        $validatedData = $request->validate([
            'country_code' => ['required', 'in:ID'],
            // Code harus unik, kecuali untuk dirinya sendiri
            'code' => ['required', 'digits:5', Rule::unique('hostnames', 'code')->ignore($hostname->id)], 
            'user_id' => ['required', 'string', 'max:255'],
            'dg_ipla_type' => ['required', 'in:G,L'],
            'location_code' => ['required', 'in:10,20'],
            'department_code' => ['required', 'string', 'max:255'],
            'pc_type' => ['required', 'in:D,L'],
        ]);

        // 2. Generate Hostname
        $shortId = strtoupper($validatedData['country_code'] . $validatedData['code']);
        $compactHostname = strtoupper(
            $validatedData['dg_ipla_type'] . 
            $validatedData['location_code'] . 
            $validatedData['department_code'] . 
            $validatedData['pc_type']
        );
        $fullHostname = Hostname::generateFullHostname($validatedData);
        
        // 3. Cek Keunikan
        
        // Cek Keunikan Full Hostname, kecuali untuk ID saat ini
        if (Hostname::where('full_hostname', $fullHostname)->where('id', '!=', $hostname->id)->exists()) {
            return back()->withInput()->with('error', "Hostname lengkap **{$fullHostname}** sudah digunakan oleh PC lain.");
        }
        
        // Cek Keunikan Hostname Ringkas, kecuali jika Hostname Ringkasnya sama persis dengan yang lama
        if ($hostname->compact_hostname !== $compactHostname && Hostname::where('compact_hostname', $compactHostname)->exists()) {
            return back()->withInput()->with('error', "Hostname ringkas **{$compactHostname}** sudah digunakan oleh PC lain. Cek G/L, Lokasi, Section, atau Tipe PC.");
        }
        
        // 4. Update Data
        $hostname->update(array_merge($validatedData, [
            'full_hostname' => $fullHostname,
            'short_id' => $shortId,
            'compact_hostname' => $compactHostname,
        ]));

        return redirect()->route('admin.hostnames.index')->with('success', 'Hostname berhasil diubah!');
    }

    // ===================================
    // HAPUS HOSTNAME
    // ===================================
    public function destroy(Hostname $hostname)
    {
        $hostname->delete();
        return back()->with('success', 'Hostname berhasil dihapus!');
    }
}