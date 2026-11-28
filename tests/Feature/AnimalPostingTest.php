<?php

namespace Tests\Feature;

use App\Models\Animal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnimalPostingTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_post_stays_private_until_admin_approves_then_can_be_adopted(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)->post(route('user.animal-posts.store'), [
            ...$this->postData(),
            'owner_id' => $admin->id,
            'approval_status' => Animal::APPROVAL_APPROVED,
            'status' => 'sudah diadopsi',
        ])
            ->assertRedirect(route('user.animal-posts.index'))
            ->assertSessionHas('success');

        $post = Animal::where('name', 'Nala')->firstOrFail();
        $this->assertSame($user->id, $post->owner_id);
        $this->assertSame(Animal::APPROVAL_PENDING, $post->approval_status);
        $this->assertSame('tersedia', $post->status);
        Storage::disk('public')->assertExists($post->photo);

        $this->actingAs($user)->get(route('catalog'))->assertDontSee('Nala');
        $this->get(route('animals.show', $post))->assertNotFound();
        $this->actingAs($user)->get(route('user.animal-posts.index'))
            ->assertOk()
            ->assertSee('Nala')
            ->assertSee('Menunggu Persetujuan');

        $this->actingAs($admin)->get(route('admin.animal-posts.index'))
            ->assertOk()
            ->assertSee('Nala')
            ->assertSee('Persetujuan Postingan Hewan');
        $this->patch(route('admin.animal-posts.update', $post), ['decision' => 'approve'])
            ->assertRedirect(route('admin.animal-posts.index'));

        $this->assertSame(Animal::APPROVAL_APPROVED, $post->fresh()->approval_status);
        $this->actingAs($user)->get(route('catalog'))->assertSee('Nala');
        $this->get(route('animals.show', $post))->assertOk()->assertSee('Nala');

        $this->actingAs($user)->get(route('adoptions.create', $post))
            ->assertOk()
            ->assertSee('Form Pengajuan Adopsi')
            ->assertSee('Nala');
        $this->post(route('adoptions.store', $post), [
            'full_name' => $user->name,
            'phone' => '081234567890',
            'address' => 'Jalan Melati Nomor 10, Bandung',
            'housing_type' => 'rumah sendiri',
            'reason' => 'Saya siap merawat Nala dengan penuh tanggung jawab.',
        ])->assertRedirect(route('user.adoptions.index'));

        $this->assertDatabaseHas('adoption_requests', [
            'user_id' => $user->id,
            'animal_id' => $post->id,
            'status' => 'Menunggu',
        ]);
    }

    public function test_admin_rejection_is_owner_visible_and_post_remains_hidden(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)->post(route('user.animal-posts.store'), $this->postData())
            ->assertRedirect(route('user.animal-posts.index'));
        $post = Animal::where('name', 'Nala')->firstOrFail();

        $this->actingAs($admin)->patch(route('admin.animal-posts.update', $post), [
            'decision' => 'reject',
            'rejection_reason' => 'Foto perlu diperjelas agar kondisi hewan dapat diperiksa.',
        ])->assertRedirect(route('admin.animal-posts.index'));

        $this->assertSame(Animal::APPROVAL_REJECTED, $post->fresh()->approval_status);
        $this->actingAs($user)->get(route('catalog'))->assertDontSee('Nala');
        $this->get(route('animals.show', $post))->assertNotFound();
        $this->actingAs($user)->get(route('user.animal-posts.index'))
            ->assertOk()
            ->assertSee('Ditolak')
            ->assertSee('Foto perlu diperjelas agar kondisi hewan dapat diperiksa.');
    }

    public function test_users_cannot_review_posts_or_view_other_users_posts(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        $post = $owner->animalPosts()->create([
            ...$this->postData(),
            'photo' => 'animal-posts/private.jpg',
            'status' => 'tersedia',
            'approval_status' => Animal::APPROVAL_PENDING,
        ]);

        $this->get(route('user.animal-posts.create'))->assertRedirect(route('login'));
        $this->get(route('admin.animal-posts.index'))->assertRedirect(route('login'));

        $this->actingAs($otherUser)->get(route('user.animal-posts.index'))
            ->assertOk()
            ->assertSee('Belum ada postingan')
            ->assertDontSee('Nala');
        $this->patch(route('admin.animal-posts.update', $post), ['decision' => 'approve'])
            ->assertForbidden();
    }

    public function test_post_requires_valid_photo_and_rejection_reason(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->from(route('user.animal-posts.create'))
            ->post(route('user.animal-posts.store'), [...$this->postData(), 'photo' => null])
            ->assertSessionHasErrors('photo');

        $this->from(route('user.animal-posts.create'))
            ->post(route('user.animal-posts.store'), [...$this->postData(), 'photo' => UploadedFile::fake()->create('besar.jpg', 3073, 'image/jpeg')])
            ->assertSessionHasErrors('photo');

        $this->assertDatabaseCount('animals', 0);
    }

    public function test_jpg_and_png_uploads_are_stored_and_resolved_in_all_views(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);
        $jpeg = base64_decode('/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////2wBDAf//////////////////////////////////////////////////////////////////////////////////////wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAb/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIQAxAAAAH/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oACAEBAAE/AKf/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oACAEDAQE/AF//xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oACAECAQE/AF//2Q==');
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC');
        $posts = [];

        foreach ([['JPG Post', 'foto.jpg', $jpeg], ['PNG Post', 'foto.png', $png]] as [$name, $filename, $contents]) {
            $payload = $this->postData();
            $payload['name'] = $name;
            $payload['photo'] = UploadedFile::fake()->createWithContent($filename, $contents);

            $this->actingAs($user)->post(route('user.animal-posts.store'), $payload)
                ->assertRedirect(route('user.animal-posts.index'));

            $post = Animal::where('name', $name)->firstOrFail();
            $this->assertStringStartsWith('animal-posts/', $post->photo);
            Storage::disk('public')->assertExists($post->photo);
            $this->assertSame(asset('storage/'.$post->photo), $post->photo_url);
            $posts[] = $post;
        }

        $userList = $this->actingAs($user)->get(route('user.animal-posts.index'))->assertOk();
        foreach ($posts as $post) {
            $userList->assertSee($post->photo_url, false);
        }

        $this->actingAs($admin)->get(route('admin.animal-posts.index'))->assertOk()
            ->assertSee($posts[0]->photo_url, false)
            ->assertSee($posts[1]->photo_url, false);

        foreach ($posts as $post) {
            $this->patch(route('admin.animal-posts.update', $post), ['decision' => 'approve'])
                ->assertRedirect(route('admin.animal-posts.index'));
        }

        $catalog = $this->actingAs($user)->get(route('catalog'))->assertOk();
        foreach ($posts as $post) {
            $catalog->assertSee($post->name)->assertSee($post->photo_url, false);
        }
    }

    public function test_existing_admin_animals_remain_approved_by_default(): void
    {
        $animal = Animal::create([
            'name' => 'Admin Legacy',
            'type' => 'Anjing',
            'breed' => null,
            'age' => '2 tahun',
            'gender' => 'Betina',
            'description' => 'Hewan yang sudah dikelola admin.',
            'status' => 'tersedia',
        ]);

        $this->assertSame(Animal::APPROVAL_APPROVED, $animal->fresh()->approval_status);
        $this->get(route('home'))->assertDontSee('Admin Legacy');
        $this->actingAs(User::factory()->create())->get(route('catalog'))->assertSee('Admin Legacy');
    }

    private function postData(): array
    {
        return [
            'name' => 'Nala',
            'type' => 'Kucing',
            'breed' => 'Domestik',
            'age' => '7 bulan',
            'gender' => 'Betina',
            'description' => 'Nala tenang, sehat, dan terbiasa tinggal di dalam rumah.',
            'vaccination_info' => 'Vaksin dasar lengkap.',
            'photo' => UploadedFile::fake()->createWithContent(
                'nala.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC')
            ),
            'adoption_reason' => 'Keluarga akan pindah dan tidak dapat membawa Nala ke tempat tinggal baru.',
        ];
    }
}