<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Petugas Laboratorium',
            'email' => 'lab@kampus.ac.id',
            'password' => Hash::make('password'),
        ]);

        $cat1 = Category::create(['name' => 'Peralatan Kimia']);
        $cat2 = Category::create(['name' => 'Peralatan Biologi']);

        Item::create([
            'name' => 'Mikropipet',
            'description' => 'Alat ukur cairan volume kecil (0.1–1000 µL)',
            'stock' => 8,
            'category_id' => $cat1->id
        ]);

        Item::create([
            'name' => 'Mikroskop Cahaya',
            'description' => 'Mikroskop untuk pengamatan sel dan jaringan',
            'stock' => 3,
            'category_id' => $cat2->id
        ]);
    }
}
