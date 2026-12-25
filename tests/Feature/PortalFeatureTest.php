<?php

namespace Tests\Feature;

use App\Models\MaritimeCourse;
use App\Models\Post;
use App\Models\TrainingShipSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PortalFeatureTest extends TestCase
{
    use RefreshDatabase;

    private string $seedPassword;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        // Password acak khusus lingkungan pengujian, tidak disimpan di kode.
        $this->seedPassword = Str::random(32);
        putenv('SEED_PASSWORD='.$this->seedPassword);
        $_ENV['SEED_PASSWORD'] = $this->seedPassword;
        $_SERVER['SEED_PASSWORD'] = $this->seedPassword;

        $this->seed();
    }

    private function admin(): User
    {
        return User::query()->where('email', 'admin@umn-maritim.ac.id')->firstOrFail();
    }

    private function editor(): User
    {
        return User::query()->where('email', 'editor@umn-maritim.ac.id')->firstOrFail();
    }

    public function test_tamu_diarahkan_ke_login_saat_membuka_admin(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/posts')->assertRedirect(route('admin.login'));
        $this->get('/admin/users')->assertRedirect(route('admin.login'));
    }

    public function test_editor_mendapat_403_pada_manajemen_pengguna(): void
    {
        $editor = $this->editor();

        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/users/create')->assertForbidden();
        $this->actingAs($editor)->post('/admin/users', [
            'name' => 'Pengguna Baru',
            'email' => 'pengguna.baru@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'editor',
        ])->assertForbidden();
    }

    public function test_admin_bisa_membuat_pelatihan_bahari(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/maritime-courses', [
            'name' => 'Pelatihan Keselamatan Kapal Uji',
            'slug' => '',
            'summary' => 'Ringkasan pelatihan uji.',
            'description' => 'Deskripsi lengkap pelatihan uji.',
            'duration_days' => 6,
            'requirements' => "Syarat pertama.\nSyarat kedua.",
            'is_active' => '1',
        ])->assertRedirect(route('admin.maritime-courses.index'));

        $course = MaritimeCourse::query()->where('name', 'Pelatihan Keselamatan Kapal Uji')->first();

        $this->assertNotNull($course);
        $this->assertSame('pelatihan-keselamatan-kapal-uji', $course->slug);
        $this->assertSame(6, $course->duration_days);
        $this->assertTrue($course->is_active);
    }

    public function test_jadwal_dengan_end_date_sebelum_start_date_ditolak(): void
    {
        $admin = $this->admin();
        $course = MaritimeCourse::query()->firstOrFail();

        $this->actingAs($admin)
            ->from('/admin/training-ship-schedules/create')
            ->post('/admin/training-ship-schedules', [
                'maritime_course_id' => $course->id,
                'ship_name' => 'KM Latih Uji',
                'departure_port' => 'Tanjung Priok',
                'start_date' => '2027-04-10',
                'end_date' => '2027-04-05',
                'capacity' => 30,
                'status' => 'dijadwalkan',
                'notes' => '',
            ])
            ->assertRedirect('/admin/training-ship-schedules/create')
            ->assertSessionHasErrors('end_date');

        $this->assertDatabaseMissing('training_ship_schedules', [
            'ship_name' => 'KM Latih Uji',
        ]);
    }

    public function test_dua_berita_berjudul_sama_mendapat_slug_berbeda(): void
    {
        $editor = $this->editor();
        $payload = [
            'title' => 'Ekspedisi Laut Kembar UMN',
            'slug' => '',
            'excerpt' => 'Ringkasan berita.',
            'body' => 'Isi berita ekspedisi laut.',
            'status' => 'draft',
        ];

        $this->actingAs($editor)->post('/admin/posts', $payload)
            ->assertRedirect(route('admin.posts.index'));
        $this->actingAs($editor)->post('/admin/posts', $payload)
            ->assertRedirect(route('admin.posts.index'));

        $slugs = Post::query()
            ->where('title', 'Ekspedisi Laut Kembar UMN')
            ->orderBy('id')
            ->pluck('slug')
            ->all();

        $this->assertSame(['ekspedisi-laut-kembar-umn', 'ekspedisi-laut-kembar-umn-2'], $slugs);
    }

    public function test_editor_bisa_membuat_berita(): void
    {
        $editor = $this->editor();

        $this->actingAs($editor)->post('/admin/posts', [
            'title' => 'Berita Baru dari Editor',
            'slug' => '',
            'excerpt' => 'Ringkasan berita editor.',
            'body' => 'Isi berita yang ditulis editor.',
            'status' => 'published',
            'published_at' => '2026-12-25T10:00',
        ])->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->where('title', 'Berita Baru dari Editor')->first();

        $this->assertNotNull($post);
        $this->assertSame($editor->id, $post->user_id);
        $this->assertSame('published', $post->status);

        $this->get('/berita/berita-baru-dari-editor')
            ->assertOk()
            ->assertSee('Berita Baru dari Editor');
    }

    public function test_halaman_publik_jadwal_tampil_dan_filter_status_bekerja(): void
    {
        $this->get('/jadwal-kapal-latih')
            ->assertOk()
            ->assertSee('Jadwal Kapal Latih')
            ->assertSee('12 – 26 Januari 2027')
            ->assertSee('15 – 22 Desember 2026');

        $this->get('/jadwal-kapal-latih?status=dibatalkan')
            ->assertOk()
            ->assertSee('15 – 22 Desember 2026')
            ->assertSee('Dibatalkan')
            ->assertDontSee('12 – 26 Januari 2027');

        $this->assertSame(1, TrainingShipSchedule::query()->where('status', 'dibatalkan')->count());
    }
}
