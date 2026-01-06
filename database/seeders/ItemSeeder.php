<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\Category;

class ItemSeeder extends Seeder
{
    public function run()
    {
        $kimia   = Category::where('name', 'Peralatan Kimia')->first();
        $biologi = Category::where('name', 'Peralatan Biologi')->first();

        $items = [
            ['name'=>'Mikropipet','description'=>'Alat ukur cairan volume kecil (0.1–1000 µL)','stock'=>8,'category_id'=>$kimia->id],
            ['name'=>'Gelas Ukur','description'=>'Gelas ukur kapasitas 500 ml','stock'=>10,'category_id'=>$kimia->id],
            ['name'=>'Mikroskop Cahaya','description'=>'Mikroskop untuk pengamatan sel dan jaringan','stock'=>3,'category_id'=>$biologi->id],
            ['name'=>'Tabung Reaksi','description'=>'Tabung kaca untuk percobaan kimia','stock'=>15,'category_id'=>$kimia->id],
            ['name'=>'Cawan Petri','description'=>'Cawan kaca untuk kultur sel atau mikroba','stock'=>12,'category_id'=>$biologi->id],
        ];

        foreach ($items as $item) {
            Item::firstOrCreate($item); // aman jika dijalankan ulang
        }
    }
}