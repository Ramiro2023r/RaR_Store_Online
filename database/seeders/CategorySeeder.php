<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Ropa de Mujer'],
            ['name' => 'Ropa de Hombre'],
            ['name' => 'Accesorios'],
            ['name' => 'Calzado'],
            ['name' => 'Ofertas'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
