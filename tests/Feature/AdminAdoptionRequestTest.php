<?php

namespace Tests\Feature;

use App\Models\AdoptionRequest;
use App\Models\Animal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAdoptionRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_approve_and_close_other_active_requests(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $animal = $this->createAnimal(['status' => 'dalam proses adopsi']);
        $firstRequest = $this->createRequest(User::factory()->create(), $animal);
        $otherRequest = $this->createRequest(User::factory()->create(), $animal);

        $this->actingAs($admin)
            ->patch(route('admin.adoptions.update', $firstRequest), [
                'decision' => 'approve',
                'admin_note' => 'Jadwal serah terima telah disepakati.',
            ])
            ->assertRedirect(route('admin.adoptions.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('adoption_requests', [
            'id' => $firstRequest->id,
            'status' => 'Disetujui',
            'admin_note' => 'Jadwal serah terima telah disepakati.',
        ]);
        $this->assertDatabaseHas('adoption_requests', [
            'id' => $otherRequest->id,
            'status' => 'Ditolak',
            'admin_note' => 'Pengajuan ditutup karena hewan telah diadopsi melalui permohonan lain.',
        ]);
        $this->assertSame('sudah diadopsi', $animal->fresh()->status);
    }

    public function test_rejection_reopens_animal_only_when_no_other_active_request_exists(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        $animal = $this->createAnimal(['status' => 'dalam proses adopsi']);
        $request = $this->createRequest($user, $animal);

        $this->actingAs($admin)
            ->patch(route('admin.adoptions.update', $request), [
                'decision' => 'reject',
                'admin_note' => 'Belum memenuhi persyaratan saat ini.',
            ])
            ->assertRedirect(route('admin.adoptions.index'));

        $this->assertDatabaseHas('adoption_requests', [
            'id' => $request->id,
            'status' => 'Ditolak',
            'admin_note' => 'Belum memenuhi persyaratan saat ini.',
        ]);
        $this->assertSame('tersedia', $animal->fresh()->status);
        $this->get(route('catalog'))->assertSee($animal->name);

        $secondAnimal = $this->createAnimal(['name' => 'Luna', 'status' => 'dalam proses adopsi']);
        $rejectedRequest = $this->createRequest(User::factory()->create(), $secondAnimal);
        $remainingRequest = $this->createRequest(User::factory()->create(), $secondAnimal);

        $this->patch(route('admin.adoptions.update', $rejectedRequest), [
            'decision' => 'reject',
            'admin_note' => 'Pengajuan ditolak.',
        ])->assertRedirect(route('admin.adoptions.index'));

        $this->assertSame('dalam proses adopsi', $secondAnimal->fresh()->status);
        $this->assertSame('Menunggu', $remainingRequest->fresh()->status);
        $this->get(route('catalog'))->assertDontSee('Luna');
    }

    public function test_admin_queue_is_role_protected_and_shows_user_submissions(): void
    {
        $animal = $this->createAnimal();
        $application = $this->createRequest(User::factory()->create(), $animal);

        $this->get(route('admin.adoptions.index'))->assertRedirect(route('login'));

        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user)->get(route('admin.adoptions.index'))->assertForbidden();
        $this->patch(route('admin.adoptions.update', $application), ['decision' => 'approve'])->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('admin.adoptions.index'))
            ->assertOk()
            ->assertSee('Kelola Pengajuan')
            ->assertSee($animal->name)
            ->assertSee($application->user->email)
            ->assertSee('Setujui')
            ->assertSee('Tolak');
    }

    public function test_finalized_request_cannot_be_reviewed_again(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $animal = $this->createAnimal(['status' => 'sudah diadopsi']);
        $application = $this->createRequest(User::factory()->create(), $animal, ['status' => 'Disetujui']);

        $this->actingAs($admin)
            ->from(route('admin.adoptions.index'))
            ->patch(route('admin.adoptions.update', $application), ['decision' => 'reject'])
            ->assertRedirect(route('admin.adoptions.index'))
            ->assertSessionHasErrors('decision');

        $this->assertSame('Disetujui', $application->fresh()->status);
        $this->assertSame('sudah diadopsi', $animal->fresh()->status);
    }

    public function test_user_submission_flows_through_admin_and_syncs_back_to_user(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);
        $animal = $this->createAnimal();

        $this->actingAs($user)
            ->post(route('adoptions.store', $animal), [
                'full_name' => $user->name,
                'phone' => '081234567890',
                'address' => 'Jalan Melati Nomor 10, Bandung',
                'housing_type' => 'rumah sendiri',
                'reason' => 'Saya siap merawat hewan dengan penuh tanggung jawab.',
            ])
            ->assertRedirect(route('user.adoptions.index'))
            ->assertSessionHas('success');

        $application = $user->adoptionRequests()->firstOrFail();
        $this->assertSame('Menunggu', $application->status);
        $this->assertSame('dalam proses adopsi', $animal->fresh()->status);

        $this->actingAs($admin)
            ->get(route('admin.adoptions.index'))
            ->assertOk()
            ->assertSee($animal->name)
            ->assertSee($user->email);

        $this->patch(route('admin.adoptions.update', $application), [
            'decision' => 'approve',
            'admin_note' => 'Pengajuan disetujui. Tim akan menghubungi untuk serah terima.',
        ])->assertRedirect(route('admin.adoptions.index'));

        $this->assertSame('sudah diadopsi', $animal->fresh()->status);
        $this->actingAs($user)
            ->get(route('user.adoptions.index'))
            ->assertOk()
            ->assertSee('Disetujui')
            ->assertSee('Pengajuan disetujui. Tim akan menghubungi untuk serah terima.');
        $this->get(route('user.adoptions.show', $application))
            ->assertOk()
            ->assertSee('Disetujui')
            ->assertSee('Pengajuan disetujui. Tim akan menghubungi untuk serah terima.');
        $this->get(route('catalog'))->assertDontSee($animal->name);
    }

    private function createAnimal(array $attributes = []): Animal
    {
        return Animal::create(array_merge([
            'name' => 'Milo',
            'type' => 'Kucing',
            'breed' => 'Domestik',
            'age' => '6 bulan',
            'gender' => 'Jantan',
            'description' => 'Ramah dan aktif.',
            'status' => 'tersedia',
        ], $attributes));
    }

    private function createRequest(User $user, Animal $animal, array $attributes = []): AdoptionRequest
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