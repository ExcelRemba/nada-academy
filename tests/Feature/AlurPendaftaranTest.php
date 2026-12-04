<?php

namespace Tests\Feature;

use App\Models\Kursus;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AlurPendaftaranTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', $this->app['db']->connection()->getDatabaseName());
    }

    public function test_valid_registration_is_saved_for_the_selected_course(): void
    {
        $course = $this->createKursus();
        $detailUrl = route('courses.show', $course);

        $this->from($detailUrl)
            ->post(route('registrations.store', $course), [
                'name' => 'Peserta Uji',
                'email' => 'peserta@example.com',
                'phone' => '081234567890',
            ])
            ->assertRedirect($detailUrl)
            ->assertSessionHas('success');

        $participantId = $this->app['db']->table('participants')
            ->where('email', 'peserta@example.com')
            ->value('id');

        $this->assertNotNull($participantId);

        $this->assertDatabaseHas('registrations', [
            'participant_id' => $participantId,
            'course_id' => $course->id,
            'status' => 'pending',
        ]);
    }

    public function test_registration_without_name_is_rejected_by_the_server(): void
    {
        $course = $this->createKursus();
        $detailUrl = route('courses.show', $course);

        $this->from($detailUrl)
            ->post(route('registrations.store', $course), [
                'name' => '',
                'email' => 'peserta@example.com',
                'phone' => '081234567890',
            ])
            ->assertRedirect($detailUrl)
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('participants', 0);
        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_guest_is_redirected_to_login_from_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_update_registration_status(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $registration = $this->createPendaftaran($this->createKursus());

        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->patch(route('admin.registrations.update', $registration), [
                'status' => 'accepted',
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'status' => 'accepted',
        ]);
    }

    public function test_regular_user_cannot_update_registration_status(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $registration = $this->createPendaftaran($this->createKursus());

        $this->actingAs($user)
            ->patch(route('admin.registrations.update', $registration), [
                'status' => 'accepted',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'status' => 'pending',
        ]);
    }

    public function test_admin_cannot_delete_course_with_registrations(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $course = $this->createKursus();
        $registration = $this->createPendaftaran($course);

        $this->actingAs($admin)
            ->delete(route('admin.courses.destroy', $course))
            ->assertRedirect(route('admin.courses.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('courses', ['id' => $course->id]);
        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'course_id' => $course->id,
        ]);
    }

    public function test_admin_can_delete_course_without_registrations(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $course = $this->createKursus();

        $this->actingAs($admin)
            ->delete(route('admin.courses.destroy', $course))
            ->assertRedirect(route('admin.courses.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_admin_can_upload_replace_and_keep_a_course_photo(): void
    {
        Storage::fake('course_photos');
        $admin = User::factory()->create(['is_admin' => true]);
        $payload = $this->createKursus()->only([
            'name', 'category', 'description', 'instructor', 'level', 'duration', 'price',
        ]);
        $payload['name'] = 'Kursus dengan Foto';
        $photo = fn () => UploadedFile::fake()->createWithContent(
            'alat.webp',
            file_get_contents(public_path('images/kursus/piano.webp')),
        );

        $this->actingAs($admin)
            ->post(route('admin.courses.store'), $payload + ['photo' => $photo()])
            ->assertRedirect(route('admin.courses.create'));

        $course = Kursus::where('name', $payload['name'])->sole();
        $firstPhoto = $course->image_path;
        Storage::disk('course_photos')->assertExists($firstPhoto);

        $editUrl = route('admin.courses.edit', $course);
        $this->get($editUrl)->assertOk()->assertSee('value="Kursus dengan Foto"', false);

        $updateUrl = route('admin.courses.update', $course);
        $this->from($editUrl)->post($updateUrl, $payload + [
            '_method' => 'PATCH',
            'photo' => UploadedFile::fake()->createWithContent('bad.txt', 'bukan gambar'),
        ])->assertRedirect($editUrl)->assertSessionHasErrors('photo');
        $this->assertSame($firstPhoto, $course->refresh()->image_path);

        $this->post($updateUrl, $payload + ['_method' => 'PATCH', 'photo' => $photo()])
            ->assertRedirect(route('admin.courses.index'));

        $newPhoto = $course->refresh()->image_path;
        $this->assertNotSame($firstPhoto, $newPhoto);
        Storage::disk('course_photos')->assertMissing($firstPhoto)->assertExists($newPhoto);

        $this->post($updateUrl, $payload + ['_method' => 'PATCH'])
            ->assertRedirect(route('admin.courses.index'));
        $this->assertSame($newPhoto, $course->refresh()->image_path);
        $this->get(route('courses.index'))->assertOk()->assertSee($course->imageUrl());
    }

    private function createPendaftaran(Kursus $course): Pendaftaran
    {
        $this->post(route('registrations.store', $course), [
            'name' => 'Peserta Uji',
            'email' => 'peserta@example.com',
            'phone' => '081234567890',
        ])->assertSessionHas('success');

        return Pendaftaran::query()
            ->where('course_id', $course->id)
            ->sole();
    }

    private function createKursus(): Kursus
    {
        return Kursus::create([
            'name' => 'Gitar Dasar',
            'category' => 'Gitar',
            'description' => 'Belajar akor dasar untuk pemula.',
            'instructor' => 'Pengajar Uji',
            'level' => 'Pemula',
            'duration' => 60,
            'price' => 150000,
        ]);
    }
}
