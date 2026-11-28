<?php

namespace Tests\Feature;

use App\Models\Animal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnimalManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_public_landing_while_logged_in_user_sees_catalog(): void
    {
        Animal::create([
            'name' => 'Milo',
            'type' => 'Kucing',
            'breed' => 'Domestik',
            'age' => '5 bulan',
            'gender' => 'Jantan',
            'description' => 'Ramah dan aktif.',
            'status' => 'tersedia',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Setiap Hewan')
            ->assertSee('Tentang Kami')
            ->assertDontSee('Milo')
            ->assertDontSee('Ajukan Adopsi');

        $this->get(route('catalog'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create(['role' => 'user']))
            ->get(route('catalog'))
            ->assertOk()
            ->assertSee('Cari Sahabat')
            ->assertSee('Milo')
            ->assertSee('Domestik')
            ->assertDontSee('Setiap Hewan Berhak Punya Rumah')
            ->assertDontSee('LANGKAH 01')
            ->assertSee('class="topbar"', false)
            ->assertSee('Navigasi dashboard user')
            ->assertSee('Akun Saya')
            ->assertSee(route('user.adoptions.index'), false)
            ->assertSee(route('user.animal-posts.create'), false)
            ->assertSee(route('user.animal-posts.index'), false)
            ->assertSee('Cari Sahabat')
            ->assertDontSee('Navigasi akun');
    }

    public function test_admin_can_create_update_and_delete_animal(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->get(route('admin.animals.index'))
            ->assertOk()
            ->assertSee('Data Hewan');
        $this->get(route('admin.animals.create'))
            ->assertOk()
            ->assertSee('Tambah Hewan');

        $animalData = [
            'name' => 'Luna',
            'type' => 'Kucing',
            'breed' => 'Persia',
            'age' => '8 bulan',
            'gender' => 'Betina',
            'description' => 'Tenang dan suka bermain.',
            'status' => 'tersedia',
        ];

        $this->post(route('admin.animals.store'), $animalData)
            ->assertRedirect(route('admin.animals.index'));

        $animal = Animal::firstOrFail();
        $this->assertDatabaseHas('animals', ['id' => $animal->id, 'name' => 'Luna']);
        $this->get(route('admin.animals.edit', $animal))
            ->assertOk()
            ->assertSee('Edit Data Hewan');

        $this->put(route('admin.animals.update', $animal), [...$animalData, 'name' => 'Luna Baru'])
            ->assertRedirect(route('admin.animals.index'));
        $this->assertDatabaseHas('animals', ['id' => $animal->id, 'name' => 'Luna Baru']);

        $this->delete(route('admin.animals.destroy', $animal))
            ->assertRedirect(route('admin.animals.index'));
        $this->assertDatabaseMissing('animals', ['id' => $animal->id]);
    }

    public function test_invalid_animal_type_is_rejected(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->from(route('admin.animals.create'))
            ->post(route('admin.animals.store'), [
                'name' => 'Hewan',
                'type' => 'Burung',
                'age' => '1 tahun',
                'gender' => 'Jantan',
                'description' => 'Deskripsi.',
                'status' => 'tersedia',
            ])
            ->assertSessionHasErrors('type');
    }

    public function test_admin_can_upload_an_animal_photo(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        Storage::fake('public');
        $photo = UploadedFile::fake()->createWithContent(
            'milo.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC')
        );

        $this->post(route('admin.animals.store'), [
            'name' => 'Milo',
            'type' => 'Kucing',
            'breed' => 'Domestik',
            'age' => '5 bulan',
            'gender' => 'Jantan',
            'description' => 'Ramah dan aktif.',
            'status' => 'tersedia',
            'photo' => $photo,
        ])->assertRedirect(route('admin.animals.index'));

        $animal = Animal::firstOrFail();
        $this->assertNotNull($animal->photo);
        Storage::disk('public')->assertExists($animal->photo);
    }

    public function test_registration_always_creates_a_hashed_user_role(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Pengguna Baru',
            'email' => 'baru@example.com',
            'password' => 'kata-sandi-rahasia',
            'password_confirmation' => 'kata-sandi-rahasia',
            'role' => 'admin',
        ])->assertRedirect(route('user.dashboard'));

        $user = User::where('email', 'baru@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('kata-sandi-rahasia', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_and_logout_work(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => 'kata-sandi-rahasia',
        ]);

        $this->post(route('login.store'), [
            'email' => 'login@example.com',
            'password' => 'kata-sandi-rahasia',
        ])->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_admin_login_defaults_to_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin-login@example.com',
            'password' => 'kata-sandi-rahasia',
        ]);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'kata-sandi-rahasia',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_landing_navigation_changes_for_guest_user_and_admin(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Tentang Kami')
            ->assertSee('Cara Adopsi')
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false)
            ->assertDontSee(route('catalog'), false)
            ->assertDontSee(route('user.adoptions.index'), false);

        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user)->get(route('home'))
            ->assertOk()
            ->assertSee(route('catalog'), false)
            ->assertSee(route('user.dashboard'), false)
            ->assertSee(route('user.adoptions.index'), false)
            ->assertSee(route('user.animal-posts.create'), false)
            ->assertSee(route('user.animal-posts.index'), false)
            ->assertSee(route('logout'), false)
            ->assertDontSee(route('admin.animal-posts.index'), false);

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('home'))
            ->assertOk()
            ->assertSee(route('admin.dashboard'), false)
            ->assertSee(route('admin.animals.index'), false)
            ->assertSee(route('admin.adoptions.index'), false)
            ->assertSee(route('admin.animal-posts.index'), false)
            ->assertSee(route('logout'), false)
            ->assertDontSee(route('user.animal-posts.create'), false);
    }

    public function test_admin_routes_require_admin_role(): void
    {
        $this->get(route('admin.animals.index'))->assertRedirect(route('login'));

        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user)->get(route('admin.animals.index'))->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('admin.animals.index'))->assertOk();
    }
}