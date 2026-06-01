<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            ['name' => 'María García', 'comment' => 'Excelente calidad en los productos. Muy recomendado.', 'rating' => 5, 'active' => true],
            ['name' => 'Carlos López', 'comment' => 'La atención fue rápida y el producto llegó en perfecto estado.', 'rating' => 5, 'active' => true],
            ['name' => 'Ana Martínez', 'comment' => 'Buenos precios y variedad. Volveré a comprar.', 'rating' => 4, 'active' => true],
            ['name' => 'Pedro Sánchez', 'comment' => 'Me encantó la calidad de los materiales. Superó mis expectativas.', 'rating' => 5, 'active' => true],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }
    }
}
