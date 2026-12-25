<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Roti Manis',
                'description' => 'Berbagai pilihan roti manis lembut dengan isian lezat.'
            ],
            [
                'name' => 'Roti Tawar',
                'description' => 'Roti tawar lembut dan bernutrisi tinggi untuk sarapan keluarga.'
            ],
            [
                'name' => 'Kue & Pastry',
                'description' => 'Kue premium dan pastry mentega ala Perancis yang renyah.'
            ],
            [
                'name' => 'Artisan Bread',
                'description' => 'Roti artisan sourdough dan gandum alami pilihan.'
            ],
            [
                'name' => 'Premium Cakes',
                'description' => 'Kue ulang tahun dan dessert cake premium lembut.'
            ],
            [
                'name' => 'Signature Cookies',
                'description' => 'Kue kering mentega renyah dan cookies cokelat melimpah.'
            ]
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description']
                ]
            );
        }
    }
}
