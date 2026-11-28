<?php

namespace Database\Seeders;

use App\Models\Animal;
use Illuminate\Database\Seeder;

class AnimalSeeder extends Seeder
{
    public function run(): void
    {
        $animals = [
            [
                'name' => 'Milo',
                'type' => 'Kucing',
                'breed' => 'Domestik',
                'age' => '5 bulan',
                'gender' => 'Jantan',
                'description' => 'Milo ramah, aktif, dan senang bermain bersama manusia.',
                'photo' => 'https://images.unsplash.com/photo-1573865526739-10659fec78a5?w=800',
            ],
            [
                'name' => 'Luna',
                'type' => 'Kucing',
                'breed' => 'Domestik',
                'age' => '8 bulan',
                'gender' => 'Betina',
                'description' => 'Luna penyayang dan nyaman berada di lingkungan yang tenang.',
                'photo' => 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=800',
            ],
            [
                'name' => 'Buddy',
                'type' => 'Anjing',
                'breed' => 'Golden Retriever',
                'age' => '1 tahun',
                'gender' => 'Jantan',
                'description' => 'Buddy bersahabat, ceria, dan suka berjalan-jalan.',
                'photo' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?w=800',
            ],
        ];

        foreach ($animals as $animal) {
            Animal::firstOrCreate(
                ['name' => $animal['name'], 'type' => $animal['type']],
                [...$animal, 'status' => 'tersedia']
            );
        }
    }
}