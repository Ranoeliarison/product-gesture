<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name'        => 'Ordinateur Portable Pro 15"',
                'sku'         => 'INFO-LP-001',
                'description' => 'Ordinateur portable haute performance, écran 15 pouces Full HD, 16 Go RAM, SSD 512 Go.',
                'price'       => 1299.99,
                'stock_qte'   => 25,
            ],
            [
                'name'        => 'Souris Sans Fil Ergonomique',
                'sku'         => 'INFO-MS-002',
                'description' => 'Souris sans fil avec capteur optique 1600 DPI, autonomie 18 mois.',
                'price'       => 49.90,
                'stock_qte'   => 120,
            ],
            [
                'name'        => 'Clavier Mécanique Rétroéclairé',
                'sku'         => 'INFO-KB-003',
                'description' => 'Clavier mécanique avec switch Cherry MX Red, rétroéclairage RGB.',
                'price'       => 89.99,
                'stock_qte'   => 60,
            ],
            [
                'name'        => 'Écran 27" 4K UHD',
                'sku'         => 'INFO-MN-004',
                'description' => 'Moniteur 27 pouces résolution 4K, dalle IPS, 60Hz, ports HDMI et DisplayPort.',
                'price'       => 449.00,
                'stock_qte'   => 18,
            ],
            [
                'name'        => 'Smartphone Android 128 Go',
                'sku'         => 'TEL-SP-005',
                'description' => 'Smartphone 6.5 pouces AMOLED, 128 Go de stockage, caméra triple 48MP.',
                'price'       => 399.00,
                'stock_qte'   => 45,
            ],
            [
                'name'        => 'Coque Smartphone Silicone',
                'sku'         => 'TEL-AC-006',
                'description' => 'Coque de protection en silicone souple, compatible modèles universels.',
                'price'       => 9.99,
                'stock_qte'   => 300,
            ],
            [
                'name'        => 'Chargeur USB-C 65W',
                'sku'         => 'TEL-CH-007',
                'description' => 'Chargeur rapide USB-C 65W compatible Power Delivery, câble 1.5m inclus.',
                'price'       => 29.90,
                'stock_qte'   => 200,
            ],
            [
                'name'        => 'Casque Audio Bluetooth',
                'sku'         => 'ELEC-CA-008',
                'description' => 'Casque supra-auriculaire Bluetooth 5.0, réduction de bruit active, autonomie 30h.',
                'price'       => 149.99,
                'stock_qte'   => 55,
            ],
            [
                'name'        => 'Enceinte Portable Waterproof',
                'sku'         => 'ELEC-EP-009',
                'description' => 'Enceinte Bluetooth portable IPX7, son 360°, autonomie 24h, résistante à l\'eau.',
                'price'       => 79.90,
                'stock_qte'   => 80,
            ],
            [
                'name'        => 'Webcam HD 1080p',
                'sku'         => 'INFO-WC-010',
                'description' => 'Webcam Full HD 1080p avec micro intégré, compatible Windows, Mac et Linux.',
                'price'       => 59.99,
                'stock_qte'   => 70,
            ],
            [
                'name'        => 'Disque Dur Externe 1 To',
                'sku'         => 'INFO-HDD-011',
                'description' => 'Disque dur externe 1 To USB 3.0, format compact, compatible Time Machine.',
                'price'       => 69.90,
                'stock_qte'   => 95,
            ],
            [
                'name'        => 'Hub USB 4 Ports',
                'sku'         => 'INFO-HB-012',
                'description' => 'Hub USB 3.0 à 4 ports avec alimentation individuelle par port.',
                'price'       => 24.99,
                'stock_qte'   => 150,
            ],
            [
                'name'        => 'T-Shirt Coton Bio Blanc',
                'sku'         => 'VET-TS-013',
                'description' => 'T-shirt 100% coton biologique, coupe classique, disponible en tailles S à XXL.',
                'price'       => 19.90,
                'stock_qte'   => 250,
            ],
            [
                'name'        => 'Pantalon Jean Slim',
                'sku'         => 'VET-JN-014',
                'description' => 'Jean slim en denim stretch, 5 poches, disponible du 36 au 46.',
                'price'       => 59.99,
                'stock_qte'   => 130,
            ],
            [
                'name'        => 'Chaise de Bureau Ergonomique',
                'sku'         => 'MOB-CH-015',
                'description' => 'Chaise de bureau réglable en hauteur, accoudoirs 4D, support lombaire ajustable.',
                'price'       => 299.00,
                'stock_qte'   => 20,
            ],
            [
                'name'        => 'Bureau Assis-Debout Électrique',
                'sku'         => 'MOB-BU-016',
                'description' => 'Bureau motorisé assis-debout, plateau 140x70 cm, hauteur réglable de 70 à 120 cm.',
                'price'       => 699.00,
                'stock_qte'   => 10,
            ],
            [
                'name'        => 'Tapis de Yoga Premium',
                'sku'         => 'SPO-TY-017',
                'description' => 'Tapis de yoga antidérapant 6mm, matière TPE écologique, 183x61 cm.',
                'price'       => 39.90,
                'stock_qte'   => 85,
            ],
            [
                'name'        => 'Gourde Isotherme 500ml',
                'sku'         => 'SPO-GO-018',
                'description' => 'Gourde inox double paroi, maintient chaud 12h et froid 24h, sans BPA.',
                'price'       => 24.99,
                'stock_qte'   => 180,
            ],
            [
                'name'        => 'Café en Grains 1 kg',
                'sku'         => 'ALI-CF-019',
                'description' => 'Café arabica en grains, torréfaction artisanale, origine Éthiopie, 1 kg.',
                'price'       => 22.50,
                'stock_qte'   => 400,
            ],
            [
                'name'        => 'Huile d\'Olive Extra Vierge 75cl',
                'sku'         => 'ALI-HO-020',
                'description' => 'Huile d\'olive extra vierge première pression à froid, 75 cl, origine Provence.',
                'price'       => 14.90,
                'stock_qte'   => 350,
            ],
        ];

        foreach ($products as $product) {
            DB::table('products')->insert([
                'name'               => $product['name'],
                'sku'                => $product['sku'],
                'description'        => $product['description'],
                'image_feature_path' => null,
                'price'              => $product['price'],
                'stock_qte'          => $product['stock_qte'],
                'created_at'         => now(),
                'updated_at'         => now(),
            ]);
        }
    }
}
