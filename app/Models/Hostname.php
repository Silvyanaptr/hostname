<?php

// app/Models/Hostname.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hostname extends Model
{
    use HasFactory;

    protected $fillable = [
        'country_code',
        'code',
        'user_id',
        'dg_ipla_type',
        'location_code',
        'department_code',
        'pc_type',
        'full_hostname',
        'short_id',
        'compact_hostname'
    ];
    
    // --- Accessor Baru ---

    /**
     * Mengambil ID PC format ringkas (misal: ID00601).
     */
    public function getShortIdAttribute()
    {
        // Menggabungkan country_code (ID) dan code (00601)
        return strtoupper($this->country_code . $this->code);
    }

    /**
     * Mengambil Hostname ringkas yang baru diminta (misal: G20INFOD).
     */
    public function getCompactHostnameAttribute()
    {
        // G + 20 + INF + D
        return strtoupper(
            $this->dg_ipla_type . 
            $this->location_code . 
            $this->department_code . 
            $this->pc_type
        );
    }
    
    // --- Modifikasi Fungsi Generate (penting untuk create/update) ---

    // Method untuk menghasilkan Hostname Lengkap Lama (untuk referensi/unique check)
    public static function generateFullHostname($data)
    {
        return strtoupper(
            "{$data['country_code']}-{$data['code']}-{$data['user_id']}-{$data['dg_ipla_type']}-{$data['location_code']}-{$data['department_code']}-{$data['pc_type']}"
        );
    }
}