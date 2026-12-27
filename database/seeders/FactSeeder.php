<?php

namespace Database\Seeders;

use App\Models\Fact;
use Illuminate\Database\Seeder;

class FactSeeder extends Seeder
{
    public function run(): void
    {
        $facts = [
            ['code' => 'F01', 'name' => 'Tujuan: perkuliahan umum', 'category' => 'usage', 'sort_order' => 1],
            ['code' => 'F02', 'name' => 'Tujuan: pekerjaan kantoran', 'category' => 'usage', 'sort_order' => 2],
            ['code' => 'F03', 'name' => 'Tujuan: pemrograman', 'category' => 'usage', 'sort_order' => 3],
            ['code' => 'F04', 'name' => 'Tujuan: desain grafis', 'category' => 'usage', 'sort_order' => 4],
            ['code' => 'F05', 'name' => 'Tujuan: video editing', 'category' => 'usage', 'sort_order' => 5],
            ['code' => 'F06', 'name' => 'Tujuan: gaming', 'category' => 'usage', 'sort_order' => 6],
            ['code' => 'F07', 'name' => 'Beban aplikasi ringan', 'category' => 'condition', 'sort_order' => 7],
            ['code' => 'F08', 'name' => 'Banyak aplikasi/aplikasi berat bersamaan', 'category' => 'condition', 'sort_order' => 8],
            ['code' => 'F09', 'name' => 'Anggaran terbatas', 'category' => 'budget', 'sort_order' => 9],
            ['code' => 'F10', 'name' => 'Anggaran longgar untuk kebutuhan ringan', 'category' => 'budget', 'sort_order' => 10],
            ['code' => 'F11', 'name' => 'Mempertimbangkan jenis penyimpanan (SSD/HDD)', 'category' => 'condition', 'sort_order' => 11],
        ];

        foreach ($facts as $fact) {
            Fact::updateOrCreate(['code' => $fact['code']], $fact);
        }
    }
}
