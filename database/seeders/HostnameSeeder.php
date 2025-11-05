<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Hostname; // Pastikan menggunakan Model Hostname

class HostnameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('hostnames')->delete(); // Kosongkan tabel sebelum diisi
        
        $data = [
            // Code: 00601
            [
                'code' => '00601',
                'user_id' => 'JOHNDOE',
                'dg_ipla_type' => 'L',
                'location_code' => '10',
                'department_code' => 'PROD',
                'pc_type' => 'L',
            ],
            // Code: 00602
            [
                'code' => '00602',
                'user_id' => 'ADMINA',
                'dg_ipla_type' => 'G',
                'location_code' => '20',
                'department_code' => 'FIN',
                'pc_type' => 'D',
            ],
            // Code: 00603
            [
                'code' => '00603',
                'user_id' => 'USERZ',
                'dg_ipla_type' => 'L',
                'location_code' => '10',
                'department_code' => 'MKT',
                'pc_type' => 'L',
            ],
        ];

        foreach ($data as $item) {
            // Gunakan metode generateFullHostname dari Model Hostname untuk konsistensi
            $fullHostname = Hostname::generateFullHostname(array_merge(['country_code' => 'ID'], $item));
            
            Hostname::create(array_merge($item, [
                'country_code' => 'ID',
                'full_hostname' => $fullHostname,
            ]));
        }
        
        $this->command->info('Hostname dummy data created successfully (from 00601 to 00603).');
    }
}