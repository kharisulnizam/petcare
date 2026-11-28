<?php

namespace Tests\Feature;

use App\Models\Animal;
use App\Models\User;
use Database\Seeders\AnimalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnimalPhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_animals_are_restored_idempotently_and_visible_in_authenticated_catalog(): void
    {
        $this->createAnimal('Existing', 'Kucing', 'animals/existing.jpg');

        (new AnimalSeeder)->run();
        (new AnimalSeeder)->run();

        $this->assertDatabaseCount('animals', 4);
        $this->actingAs(User::factory()->create())->get(route('catalog'))
            ->assertOk()
            ->assertSee('Milo')
            ->assertSee('Luna')
            ->assertSee('Buddy');

        $this->assertStringStartsWith('https://images.unsplash.com/', Animal::where('name', 'Milo')->firstOrFail()->photo_url);
    }

    public function test_photo_url_supports_storage_paths_and_type_defaults(): void
    {
        $storedPhoto = $this->createAnimal('Stored', 'Kucing', 'animals/stored.jpg');
        $catWithoutPhoto = $this->createAnimal('No Photo Cat', 'Kucing', null);
        $dogWithoutPhoto = $this->createAnimal('No Photo Dog', 'Anjing', null);

        $this->assertSame(asset('storage/animals/stored.jpg'), $storedPhoto->photo_url);
        $this->assertStringContainsString('photo-1573865526739', $catWithoutPhoto->photo_url);
        $this->assertStringContainsString('photo-1552053831', $dogWithoutPhoto->photo_url);
    }

    public function test_homepage_search_and_filters_return_matching_animals_with_detail_action(): void
    {
        (new AnimalSeeder)->run();

        $this->actingAs(User::factory()->create())->get(route('catalog', [
            'search' => 'Luna',
            'type' => 'Kucing',
            'gender' => 'Betina',
        ]))
            ->assertOk()
            ->assertSee('Luna')
            ->assertSee('Lihat Detail')
            ->assertSee('Ajukan Adopsi')
            ->assertSee(route('adoptions.create', Animal::where('name', 'Luna')->firstOrFail()), false)
            ->assertDontSee('Milo')
            ->assertDontSee('Buddy');
    }

    private function createAnimal(string $name, string $type, ?string $photo): Animal
    {
        return Animal::create([
            'name' => $name,
            'type' => $type,
            'breed' => 'Campuran',
            'age' => '1 tahun',
            'gender' => 'Jantan',
            'description' => 'Hewan untuk pengujian gambar.',
            'photo' => $photo,
            'status' => 'tersedia',
        ]);
    }
}