<?php

namespace Tests\Feature;

use App\Models\AdoptionRequest;
use App\Models\Animal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnimalDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_detail_page_loads_animal_by_id_and_shows_database_information(): void
    {
        $animal = $this->createAnimal([
            'vaccination_info' => 'Vaksin rabies, 12 Oktober 2026.',
        ]);

        $this->get(route('animals.show', $animal))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())->get(route('animals.show', $animal))
            ->assertOk()
            ->assertSee($animal->name)
            ->assertSee($animal->photo_url)
            ->assertSee('Vaksin rabies, 12 Oktober 2026.')
            ->assertSee('Domestic Shorthair')
            ->assertSee('Ajukan Adopsi')
            ->assertSee(route('adoptions.create', $animal), false)
            ->assertSee(route('adoptions.create', $animal), false);
    }

    public function test_logged_in_user_can_save_and_remove_animal_favorite(): void
    {
        $user = User::factory()->create();
        $animal = $this->createAnimal();

        $this->actingAs($user)
            ->post(route('animals.favorites.toggle', $animal))
            ->assertRedirect();
        $this->assertDatabaseHas('animal_user', ['user_id' => $user->id, 'animal_id' => $animal->id]);

        $this->post(route('animals.favorites.toggle', $animal))->assertRedirect();
        $this->assertDatabaseMissing('animal_user', ['user_id' => $user->id, 'animal_id' => $animal->id]);
    }

    public function test_adoption_request_requires_login_and_marks_animal_in_process(): void
    {
        $animal = $this->createAnimal();
        $this->get(route('adoptions.create', $animal))->assertRedirect(route('login'));

        $user = User::factory()->create();
        $this->actingAs($user)
            ->get(route('adoptions.create', $animal))
            ->assertOk()
            ->assertSee('Form Pengajuan Adopsi')
            ->assertSee('class="animal-thumb" src="'.$animal->photo_url.'"', false)
            ->assertSee('Hewan yang diajukan')
            ->assertSee($animal->type)
            ->assertSee($animal->breed)
            ->assertSee($animal->age)
            ->assertSee('Tersedia')
            ->assertSee('Nama lengkap')
            ->assertSee('Nomor WhatsApp')
            ->assertSee('Alamat lengkap')
            ->assertSee('Jenis tempat tinggal')
            ->assertSee('Alasan ingin mengadopsi');

        $this->post(route('adoptions.store', $animal), [
            'full_name' => 'Nama Pemohon',
            'phone' => '081234567890',
            'address' => 'Jalan Melati Nomor 10, Bandung',
            'housing_type' => 'rumah sendiri',
            'reason' => 'Saya siap memberikan waktu dan perawatan penuh setiap hari.',
            'user_id' => User::factory()->create()->id,
        ])->assertRedirect(route('user.adoptions.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('adoption_requests', [
            'user_id' => $user->id,
            'animal_id' => $animal->id,
            'full_name' => 'Nama Pemohon',
            'address' => 'Jalan Melati Nomor 10, Bandung',
            'housing_type' => 'rumah sendiri',
            'reason' => 'Saya siap memberikan waktu dan perawatan penuh setiap hari.',
            'status' => 'Menunggu',
        ]);
        $this->assertDatabaseHas('adoption_requests', [
            'user_id' => $user->id,
            'animal_id' => $animal->id,
            'phone' => '081234567890',
            'status' => 'Menunggu',
        ]);
        $this->assertSame('dalam proses adopsi', $animal->fresh()->status);
        $this->assertInstanceOf(AdoptionRequest::class, $user->adoptionRequests()->firstOrFail());
    }

    public function test_guest_returns_to_selected_animal_form_after_login(): void
    {
        $animal = $this->createAnimal();
        $user = User::factory()->create([
            'email' => 'adopter@example.com',
            'password' => 'kata-sandi-rahasia',
        ]);

        $this->get(route('adoptions.create', $animal))
            ->assertRedirect(route('login'));

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'kata-sandi-rahasia',
        ])->assertRedirect(route('adoptions.create', $animal));

        $this->get(route('adoptions.create', $animal))
            ->assertOk()
            ->assertSee($animal->name)
            ->assertSee('Form Pengajuan Adopsi');
    }

    public function test_adoption_form_uses_animal_photo_resolver_for_url_and_uploaded_photo(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $animals = [
            $this->createAnimal([
                'name' => 'URL Photo',
                'photo' => 'https://images.example.test/pet.jpg',
            ]),
            $this->createAnimal([
                'name' => 'Uploaded Photo',
                'photo' => 'animals/uploaded-pet.jpg',
            ]),
        ];

        foreach ($animals as $animal) {
            $this->get(route('adoptions.create', $animal))
                ->assertOk()
                ->assertSee('class="animal-thumb" src="'.$animal->photo_url.'"', false)
                ->assertDontSee('name="photo"', false);
        }
    }

    public function test_active_duplicate_request_is_rejected(): void
    {
        $user = User::factory()->create();
        $animal = $this->createAnimal();
        $user->adoptionRequests()->create([
            'animal_id' => $animal->id,
            'full_name' => $user->name,
            'phone' => '081234567890',
            'address' => 'Jalan Melati Nomor 10, Bandung',
            'housing_type' => 'rumah sendiri',
            'reason' => 'Saya siap merawatnya setiap hari.',
            'status' => 'Menunggu',
        ]);

        $this->actingAs($user)
            ->from(route('adoptions.create', $animal))
            ->post(route('adoptions.store', $animal), $this->validApplicationData())
            ->assertRedirect(route('animals.show', $animal))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('adoption_requests', 1);
    }

    public function test_adopted_animal_cannot_be_requested(): void
    {
        $user = User::factory()->create();
        $animal = $this->createAnimal(['status' => 'sudah diadopsi']);

        $this->actingAs($user)
            ->get(route('adoptions.create', $animal))
            ->assertRedirect(route('animals.show', $animal));
        $this->post(route('adoptions.store', $animal), $this->validApplicationData())
            ->assertRedirect(route('animals.show', $animal));

        $this->assertDatabaseCount('adoption_requests', 0);
    }

    public function test_application_fields_are_validated(): void
    {
        $user = User::factory()->create();
        $animal = $this->createAnimal();

        $this->actingAs($user)
            ->from(route('adoptions.create', $animal))
            ->post(route('adoptions.store', $animal), [
                'full_name' => '',
                'phone' => 'abc',
                'address' => 'short',
                'housing_type' => 'hotel',
                'reason' => 'singkat',
            ])
            ->assertSessionHasErrors(['full_name', 'phone', 'address', 'housing_type', 'reason']);

        $this->assertDatabaseCount('adoption_requests', 0);
    }

    public function test_user_can_only_list_and_view_their_own_adoption_requests(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownedRequest = $this->createAdoptionRecord($owner, $this->createAnimal(['name' => 'Hewan Saya']), [
            'admin_note' => 'Mohon menunggu jadwal wawancara.',
        ]);
        $otherRequest = $this->createAdoptionRecord($otherUser, $this->createAnimal(['name' => 'Hewan Orang Lain']));

        $this->actingAs($owner)
            ->get(route('user.adoptions.index'))
            ->assertOk()
            ->assertSee('Hewan Saya')
            ->assertSee('Menunggu')
            ->assertSee('Mohon menunggu jadwal wawancara.')
            ->assertDontSee('Hewan Orang Lain');

        $this->get(route('user.adoptions.show', $ownedRequest))
            ->assertOk()
            ->assertSee('Mohon menunggu jadwal wawancara.')
            ->assertDontSee('name="status"');

        $this->get(route('user.adoptions.show', $otherRequest))->assertNotFound();
    }

    public function test_dashboard_and_empty_adoption_state_are_available_to_authenticated_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('user.dashboard'))
            ->assertOk()
            ->assertSee('Pengajuan Saya')
            ->assertSee('Cari Hewan')
            ->assertSee(route('user.adoptions.index'), false);

        $this->get(route('user.adoptions.index'))
            ->assertOk()
            ->assertSee('Belum ada pengajuan')
            ->assertSee('Cari Hewan');
    }

    private function createAnimal(array $attributes = []): Animal
    {
        return Animal::create(array_merge([
            'name' => 'Milo Detail',
            'type' => 'Kucing',
            'breed' => 'Domestic Shorthair',
            'age' => '8 bulan',
            'gender' => 'Jantan',
            'description' => 'Aktif, ramah, dan suka bermain.',
            'photo' => null,
            'status' => 'tersedia',
        ], $attributes));
    }

    private function validApplicationData(): array
    {
        return [
            'full_name' => 'Nama Pemohon',
            'phone' => '081234567890',
            'address' => 'Jalan Melati Nomor 10, Bandung',
            'housing_type' => 'rumah sendiri',
            'reason' => 'Saya siap memberikan waktu dan perawatan penuh setiap hari.',
        ];
    }

    private function createAdoptionRecord(User $user, Animal $animal, array $attributes = []): AdoptionRequest
    {
        return $user->adoptionRequests()->create(array_merge([
            'animal_id' => $animal->id,
            'full_name' => $user->name,
            'phone' => '081234567890',
            'address' => 'Jalan Melati Nomor 10, Bandung',
            'housing_type' => 'rumah sendiri',
            'reason' => 'Saya siap merawat hewan dengan penuh tanggung jawab.',
            'status' => 'Menunggu',
        ], $attributes));
    }
}