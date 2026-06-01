<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Ropa de Mujer (category_id: 1)
            ['category_id' => 1, 'name' => 'Vestido Floral Primavera', 'description' => 'Vestido ligero con estampado floral, ideal para la temporada de primavera.', 'price' => 89.90, 'offer_price' => 69.90, 'stock' => 25, 'featured' => true, 'status' => true],
            ['category_id' => 1, 'name' => 'Blusa Satinada Elegante', 'description' => 'Blusa de satín con cuello en V, perfecta para ocasiones especiales.', 'price' => 59.90, 'offer_price' => null, 'stock' => 15, 'featured' => false, 'status' => true],
            ['category_id' => 1, 'name' => 'Falda Midi Plisada', 'description' => 'Falda midi plisada con cintura elástica, disponible en varios colores.', 'price' => 74.90, 'offer_price' => null, 'stock' => 20, 'featured' => true, 'status' => true],
            // Ropa de Hombre (category_id: 2)
            ['category_id' => 2, 'name' => 'Camisa Oxford Blanca', 'description' => 'Camisa clásica Oxford de algodón, corte moderno.', 'price' => 79.90, 'offer_price' => 64.90, 'stock' => 30, 'featured' => true, 'status' => true],
            ['category_id' => 2, 'name' => 'Pantalón Chino Beige', 'description' => 'Pantalón chino de vestir, cómodo y elegante.', 'price' => 89.90, 'offer_price' => null, 'stock' => 18, 'featured' => false, 'status' => true],
            ['category_id' => 2, 'name' => 'Chaqueta Denim Clásica', 'description' => 'Chaqueta de mezclilla con corte clásico, botones metálicos.', 'price' => 129.90, 'offer_price' => 99.90, 'stock' => 10, 'featured' => true, 'status' => true],
            // Accesorios (category_id: 3)
            ['category_id' => 3, 'name' => 'Reloj de Cuero Premium', 'description' => 'Reloj analógico con correa de cuero genuino.', 'price' => 159.90, 'offer_price' => null, 'stock' => 8, 'featured' => true, 'status' => true],
            ['category_id' => 3, 'name' => 'Mochila Urbana 30L', 'description' => 'Mochila resistente al agua con compartimiento para laptop.', 'price' => 99.90, 'offer_price' => 79.90, 'stock' => 22, 'featured' => false, 'status' => true],
            // Calzado (category_id: 4)
            ['category_id' => 4, 'name' => 'Zapatillas Deportivas Air', 'description' => 'Zapatillas con amortiguación Air, suela antideslizante.', 'price' => 199.90, 'offer_price' => 169.90, 'stock' => 12, 'featured' => true, 'status' => true],
            ['category_id' => 4, 'name' => 'Botines de Cuero para Dama', 'description' => 'Botines de cuero con tacón block, forro interior suave.', 'price' => 149.90, 'offer_price' => null, 'stock' => 6, 'featured' => false, 'status' => true],
            ['category_id' => 4, 'name' => 'Sandalias Veraniegas', 'description' => 'Sandalias cómodas con suela de goma, ideales para el verano.', 'price' => 49.90, 'offer_price' => 34.90, 'stock' => 35, 'featured' => false, 'status' => true],
            // Ofertas (category_id: 5)
            ['category_id' => 5, 'name' => 'Pack 2 Polos Básicos', 'description' => 'Lote de 2 polos de algodón peinado, colores básicos.', 'price' => 39.90, 'offer_price' => 29.90, 'stock' => 50, 'featured' => true, 'status' => true],
        ];

        foreach ($products as $data) {
            $product = Product::create($data);

            ProductImage::create([
                'product_id' => $product->id,
                'image' => 'products/placeholder.jpg',
            ]);
        }
    }
}
