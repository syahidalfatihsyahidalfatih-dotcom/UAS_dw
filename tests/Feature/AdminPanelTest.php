<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\MaritimeCourse;
use App\Models\Post;
use App\Models\Setting;
use App\Models\StudyProgram;
use App\Models\TrainingShipSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private const PNG_SATU = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAusB9Y9Z2S8AAAAASUVORK5CYII=';

    private const PNG_DUA = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';

    private string $seedPassword;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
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

    private function fakePng(string $name, string $base64 = self::PNG_SATU): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode($base64));
    }

    private function validSettingsPayload(array $overrides = []): array
    {
        return array_merge([
            'hero_title' => 'Hero Baru UMN',
            'hero_subtitle' => 'Subjudul hero baru yang singkat.',
            'rector_name' => 'Prof. Baru',
            'rector_title' => 'Rektor UMN',
            'rector_welcome' => 'Sambutan rektor yang baru.',
            'visi' => 'Visi baru universitas.',
            'misi' => "Butir Satu|Deskripsi butir satu.\nButir Dua|Deskripsi butir dua.",
            'address' => 'Jl. Baru No. 1, Jakarta',
            'email' => 'humas@umn-maritim.ac.id',
            'phone' => '(021) 1234-5678',
            'social_facebook' => 'https://facebook.com/umn',
            'social_instagram' => 'https://instagram.com/umn',
            'social_youtube' => '',
            'social_twitter' => '',
        ], $overrides);
    }

    public function test_tamu_diarahkan_ke_login_dan_halaman_login_tersedia(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/posts')->assertRedirect('/admin/login');
        $this->get('/admin/users')->assertRedirect('/admin/login');

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Masuk Panel Admin')
            ->assertDontSee('Daftar Akun');
    }

    public function test_login_dan_logout_berhasil(): void
    {
        $admin = $this->admin();

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => $this->seedPassword,
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Dasbor')
            ->assertSee('Berita');

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_login_ditolak_dengan_kata_sandi_salah(): void
    {
        $admin = $this->admin();

        $this->from('/admin/login')->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'kata-sandi-salah',
        ])->assertRedirect('/admin/login');

        $this->assertGuest();
        $this->get('/admin/login')->assertSee('Email atau kata sandi tidak sesuai.');
    }

    public function test_percobaan_login_dibatasi_setelah_lima_kali_gagal(): void
    {
        $admin = $this->admin();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', [
                'email' => $admin->email,
                'password' => 'kata-sandi-salah',
            ]);
        }

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => $this->seedPassword,
        ]);

        $this->assertGuest();
        $this->get('/admin/login')->assertSee('Terlalu banyak percobaan login');
    }

    public function test_editor_ditolak_403_pada_modul_khusus_admin(): void
    {
        $editor = $this->editor();

        $this->actingAs($editor)->get('/admin')->assertOk();
        $this->actingAs($editor)->get('/admin/posts')->assertOk();
        $this->actingAs($editor)->get('/admin/announcements')->assertOk();

        $urls = [
            '/admin/users',
            '/admin/settings',
            '/admin/study-programs',
            '/admin/facilities',
            '/admin/maritime-courses',
            '/admin/training-ship-schedules',
        ];

        foreach ($urls as $url) {
            $this->actingAs($editor)->get($url)->assertForbidden();
        }

        $this->actingAs($editor)->post('/admin/users', [
            'name' => 'Penyusup',
            'email' => 'penyusup@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'admin',
        ])->assertForbidden();

        $this->actingAs($editor)->delete('/admin/users/'.$this->admin()->id)->assertForbidden();
    }

    public function test_admin_dapat_menambah_mengubah_dan_menghapus_berita(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/posts/create')->assertOk()->assertSee('Tambah Berita');

        $this->actingAs($admin)->post('/admin/posts', [
            'title' => 'Ekspedisi Samudra Uji Coba',
            'slug' => '',
            'excerpt' => 'Ringkasan berita uji coba.',
            'body' => 'Paragraf pertama berita uji coba.',
            'cover_image' => $this->fakePng('sampul.png'),
            'status' => 'published',
            'published_at' => '2026-12-24T09:30',
        ])->assertRedirect('/admin/posts');

        $post = Post::query()->where('title', 'Ekspedisi Samudra Uji Coba')->firstOrFail();
        $this->assertSame('ekspedisi-samudra-uji-coba', $post->slug);
        $this->assertSame($admin->id, $post->user_id);
        $this->assertNotNull($post->cover_image);
        Storage::disk('public')->assertExists($post->cover_image);

        $oldImage = $post->cover_image;

        $this->actingAs($admin)->get('/admin/posts/'.$post->id.'/edit')->assertOk()->assertSee('Ekspedisi Samudra Uji Coba');

        $this->actingAs($admin)->put('/admin/posts/'.$post->id, [
            'title' => 'Ekspedisi Samudra Uji Coba Diperbarui',
            'slug' => $post->slug,
            'excerpt' => 'Ringkasan diperbarui.',
            'body' => 'Isi berita yang sudah diperbarui.',
            'cover_image' => $this->fakePng('sampul-baru.png', self::PNG_DUA),
            'status' => 'draft',
            'published_at' => '2026-12-24T09:30',
        ])->assertRedirect('/admin/posts');

        $post->refresh();
        $this->assertSame('Ekspedisi Samudra Uji Coba Diperbarui', $post->title);
        $this->assertSame('draft', $post->status);
        $this->assertNotSame($oldImage, $post->cover_image);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($post->cover_image);

        $newImage = $post->cover_image;

        $this->actingAs($admin)->delete('/admin/posts/'.$post->id)->assertRedirect('/admin/posts');

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk('public')->assertMissing($newImage);
    }

    public function test_validasi_berita_menolak_data_tidak_valid_dengan_pesan_indonesia(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $response = $this->actingAs($admin)->from('/admin/posts/create')->post('/admin/posts', [
            'title' => '',
            'slug' => 'Slug Tidak Valid!',
            'body' => '',
            'cover_image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            'status' => 'published',
            'published_at' => '',
        ]);

        $response->assertRedirect('/admin/posts/create');
        $response->assertSessionHasErrors([
            'title' => 'Kolom judul wajib diisi.',
            'slug' => 'Format slug tidak valid.',
        ]);
        $response->assertSessionHasErrors(['body', 'cover_image', 'published_at']);
    }

    public function test_slug_berita_bentrok_otomatis_mendapat_akhiran_angka(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/posts', [
            'title' => 'Berita Kembar',
            'slug' => '',
            'body' => 'Isi berita.',
            'status' => 'draft',
        ])->assertRedirect('/admin/posts');

        $this->actingAs($admin)->post('/admin/posts', [
            'title' => 'Berita Kembar',
            'slug' => '',
            'body' => 'Isi berita kedua.',
            'status' => 'draft',
        ])->assertRedirect('/admin/posts');

        $this->assertDatabaseHas('posts', ['slug' => 'berita-kembar']);
        $this->assertDatabaseHas('posts', ['slug' => 'berita-kembar-2']);
    }

    public function test_crud_pengumuman_dan_validasi_status_terbit(): void
    {
        $editor = $this->editor();

        $this->actingAs($editor)->post('/admin/announcements', [
            'title' => 'Pengumuman Uji Coba',
            'slug' => '',
            'body' => 'Isi pengumuman uji coba.',
            'priority' => 'normal',
            'status' => 'published',
            'published_at' => '',
        ])->assertSessionHasErrors('published_at');

        $this->actingAs($editor)->post('/admin/announcements', [
            'title' => 'Pengumuman Uji Coba',
            'slug' => '',
            'body' => 'Isi pengumuman uji coba.',
            'priority' => 'penting',
            'status' => 'published',
            'published_at' => '2026-12-23T08:00',
        ])->assertRedirect('/admin/announcements');

        $announcement = Announcement::query()->where('title', 'Pengumuman Uji Coba')->firstOrFail();
        $this->assertSame('pengumuman-uji-coba', $announcement->slug);
        $this->assertSame($editor->id, $announcement->user_id);

        $this->actingAs($editor)->get('/admin/announcements/'.$announcement->id.'/edit')->assertOk();

        $this->actingAs($editor)->put('/admin/announcements/'.$announcement->id, [
            'title' => 'Pengumuman Uji Coba Diubah',
            'slug' => $announcement->slug,
            'body' => 'Isi pengumuman yang diubah.',
            'priority' => 'normal',
            'status' => 'draft',
            'published_at' => '',
        ])->assertRedirect('/admin/announcements');

        $this->assertDatabaseHas('announcements', [
            'id' => $announcement->id,
            'title' => 'Pengumuman Uji Coba Diubah',
            'status' => 'draft',
        ]);

        $this->actingAs($editor)->delete('/admin/announcements/'.$announcement->id)->assertRedirect('/admin/announcements');
        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_admin_dapat_mengelola_program_studi_dan_fasilitas_dengan_gambar(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/study-programs', [
            'name' => 'Teknologi Informasi Maritim',
            'slug' => '',
            'degree' => 'S1',
            'faculty' => 'Fakultas Teknologi Maritim',
            'description' => 'Program studi baru.',
            'is_active' => '1',
            'sort_order' => '7',
        ])->assertRedirect('/admin/study-programs');

        $program = StudyProgram::query()->where('name', 'Teknologi Informasi Maritim')->firstOrFail();
        $this->assertSame('teknologi-informasi-maritim', $program->slug);

        $this->actingAs($admin)->put('/admin/study-programs/'.$program->id, [
            'name' => 'Teknologi Informasi Maritim Diperbarui',
            'slug' => $program->slug,
            'degree' => 'D3',
            'faculty' => 'Fakultas Teknologi Maritim',
            'description' => 'Deskripsi diperbarui.',
            'is_active' => '0',
            'sort_order' => '2',
        ])->assertRedirect('/admin/study-programs');

        $this->assertDatabaseHas('study_programs', [
            'id' => $program->id,
            'degree' => 'D3',
            'is_active' => 0,
            'sort_order' => 2,
        ]);

        $this->actingAs($admin)->post('/admin/facilities', [
            'name' => 'Laboratorium Uji Baru',
            'slug' => '',
            'description' => 'Fasilitas baru.',
            'image' => $this->fakePng('fasilitas.png'),
            'is_active' => '1',
            'sort_order' => '5',
        ])->assertRedirect('/admin/facilities');

        $facility = Facility::query()->where('name', 'Laboratorium Uji Baru')->firstOrFail();
        $this->assertNotNull($facility->image);
        Storage::disk('public')->assertExists($facility->image);

        $oldImage = $facility->image;

        $this->actingAs($admin)->put('/admin/facilities/'.$facility->id, [
            'name' => 'Laboratorium Uji Baru Diperbarui',
            'slug' => $facility->slug,
            'description' => 'Diperbarui.',
            'image' => $this->fakePng('fasilitas-baru.png', self::PNG_DUA),
            'is_active' => '1',
            'sort_order' => '6',
        ])->assertRedirect('/admin/facilities');

        $facility->refresh();
        $this->assertNotSame($oldImage, $facility->image);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($facility->image);

        $newImage = $facility->image;

        $this->actingAs($admin)->delete('/admin/facilities/'.$facility->id)->assertRedirect('/admin/facilities');
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
        Storage::disk('public')->assertMissing($newImage);

        $this->actingAs($admin)->delete('/admin/study-programs/'.$program->id)->assertRedirect('/admin/study-programs');
        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
    }

    public function test_admin_dapat_mengelola_pelatihan_dan_jadwal_dengan_validasi(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/maritime-courses', [
            'name' => 'Pelatihan Uji Navigasi',
            'slug' => '',
            'summary' => 'Ringkasan pelatihan.',
            'description' => 'Deskripsi pelatihan uji.',
            'duration_days' => 5,
            'requirements' => "Syarat satu.\nSyarat dua.",
            'image' => $this->fakePng('pelatihan.png'),
            'is_active' => '1',
        ])->assertRedirect('/admin/maritime-courses');

        $course = MaritimeCourse::query()->where('name', 'Pelatihan Uji Navigasi')->firstOrFail();
        $this->assertSame('pelatihan-uji-navigasi', $course->slug);
        Storage::disk('public')->assertExists($course->image);

        $this->actingAs($admin)->post('/admin/training-ship-schedules', [
            'maritime_course_id' => $course->id,
            'ship_name' => 'KM Uji Latih',
            'departure_port' => 'Tanjung Priok',
            'start_date' => '2027-03-10',
            'end_date' => '2027-03-05',
            'capacity' => 20,
            'status' => 'dijadwalkan',
            'notes' => 'Catatan.',
        ])->assertSessionHasErrors('end_date');

        $this->actingAs($admin)->post('/admin/training-ship-schedules', [
            'maritime_course_id' => $course->id,
            'ship_name' => 'KM Uji Latih',
            'departure_port' => 'Tanjung Priok',
            'start_date' => '2027-03-10',
            'end_date' => '2027-03-15',
            'capacity' => 0,
            'status' => 'dijadwalkan',
        ])->assertSessionHasErrors('capacity');

        $this->actingAs($admin)->post('/admin/training-ship-schedules', [
            'maritime_course_id' => $course->id,
            'ship_name' => 'KM Uji Latih',
            'departure_port' => 'Tanjung Priok',
            'start_date' => '2027-03-10',
            'end_date' => '2027-03-15',
            'capacity' => 20,
            'status' => 'dijadwalkan',
            'notes' => 'Catatan jadwal.',
        ])->assertRedirect('/admin/training-ship-schedules');

        $schedule = TrainingShipSchedule::query()->where('ship_name', 'KM Uji Latih')->firstOrFail();
        $this->assertSame($course->id, $schedule->maritime_course_id);
        $this->assertSame(20, $schedule->capacity);

        $this->actingAs($admin)->put('/admin/training-ship-schedules/'.$schedule->id, [
            'maritime_course_id' => $course->id,
            'ship_name' => 'KM Uji Latih Diubah',
            'departure_port' => 'Belawan',
            'start_date' => '2027-03-10',
            'end_date' => '2027-03-10',
            'capacity' => 25,
            'status' => 'berlangsung',
            'notes' => '',
        ])->assertRedirect('/admin/training-ship-schedules');

        $this->assertDatabaseHas('training_ship_schedules', [
            'id' => $schedule->id,
            'ship_name' => 'KM Uji Latih Diubah',
            'capacity' => 25,
            'status' => 'berlangsung',
        ]);

        // Menghapus pelatihan otomatis menghapus jadwal terkait (cascade).
        $this->actingAs($admin)->delete('/admin/maritime-courses/'.$course->id)->assertRedirect('/admin/maritime-courses');
        $this->assertDatabaseMissing('maritime_courses', ['id' => $course->id]);
        $this->assertDatabaseMissing('training_ship_schedules', ['id' => $schedule->id]);
        Storage::disk('public')->assertMissing($course->image);
    }

    public function test_admin_dapat_mengubah_pengaturan_dan_foto_rektor(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/settings')->assertOk()->assertSee('Pengaturan Situs');

        $this->actingAs($admin)->put('/admin/settings', $this->validSettingsPayload([
            'rector_photo' => $this->fakePng('rektor-baru.png'),
        ]))->assertRedirect('/admin/settings');

        $this->assertSame('Hero Baru UMN', Setting::query()->where('key', 'hero_title')->value('value'));

        $firstPhoto = Setting::query()->where('key', 'rector_photo')->value('value');
        $this->assertNotNull($firstPhoto);
        $this->assertStringStartsWith('settings/', $firstPhoto);
        Storage::disk('public')->assertExists($firstPhoto);

        $this->actingAs($admin)->put('/admin/settings', $this->validSettingsPayload([
            'hero_title' => 'Hero Baru Kedua',
            'rector_photo' => $this->fakePng('rektor-kedua.png', self::PNG_DUA),
        ]))->assertRedirect('/admin/settings');

        $secondPhoto = Setting::query()->where('key', 'rector_photo')->value('value');
        $this->assertNotSame($firstPhoto, $secondPhoto);
        Storage::disk('public')->assertMissing($firstPhoto);
        Storage::disk('public')->assertExists($secondPhoto);

        // Perubahan langsung tampil di halaman publik.
        $this->get('/')
            ->assertOk()
            ->assertSee('Hero Baru Kedua')
            ->assertSee('Prof. Baru');

        $this->get('/visi-misi')
            ->assertOk()
            ->assertSee('Visi baru universitas.')
            ->assertSee('Butir Satu')
            ->assertSee('Butir Dua');

        $this->actingAs($admin)->put('/admin/settings', $this->validSettingsPayload([
            'email' => 'bukan-email',
        ]))->assertSessionHasErrors('email');
    }

    public function test_admin_dapat_mengelola_pengguna_dan_tidak_dapat_menghapus_akun_sendiri(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Staf Baru UMN',
            'email' => 'staf.baru@umn-maritim.ac.id',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'editor',
        ])->assertRedirect('/admin/users');

        $user = User::query()->where('email', 'staf.baru@umn-maritim.ac.id')->firstOrFail();
        $this->assertSame('editor', $user->role);
        $this->assertTrue(Hash::check('rahasia123', $user->password));

        // Email duplikat ditolak.
        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Duplikat',
            'email' => 'staf.baru@umn-maritim.ac.id',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'editor',
        ])->assertSessionHasErrors('email');

        // Ubah tanpa mengisi kata sandi tetap mempertahankan kata sandi lama.
        $this->actingAs($admin)->put('/admin/users/'.$user->id, [
            'name' => 'Staf Baru Diubah',
            'email' => 'staf.baru@umn-maritim.ac.id',
            'password' => '',
            'password_confirmation' => '',
            'role' => 'admin',
        ])->assertRedirect('/admin/users');

        $user->refresh();
        $this->assertSame('Staf Baru Diubah', $user->name);
        $this->assertSame('admin', $user->role);
        $this->assertTrue(Hash::check('rahasia123', $user->password));

        $this->actingAs($admin)->delete('/admin/users/'.$admin->id)->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Pengguna yang masih memiliki berita/pengumuman tidak dapat dihapus.
        $editor = $this->editor();
        $this->actingAs($admin)->delete('/admin/users/'.$editor->id)->assertRedirect('/admin/users');
        $this->assertDatabaseHas('users', ['id' => $editor->id]);

        // Pengguna tanpa konten dapat dihapus.
        $this->actingAs($admin)->delete('/admin/users/'.$user->id)->assertRedirect('/admin/users');
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_daftar_admin_berpaginasi_lima_belas_dan_pencarian_mempertahankan_query(): void
    {
        $admin = $this->admin();
        $editor = $this->editor();

        foreach (range(1, 16) as $number) {
            Post::query()->create([
                'user_id' => $editor->id,
                'title' => sprintf('Berita Uji %02d', $number),
                'body' => 'Isi berita uji.',
                'status' => 'draft',
            ]);
        }

        $this->actingAs($admin)->get('/admin/posts')
            ->assertOk()
            ->assertSee('Berita Uji 16')
            ->assertDontSee('Berita Uji 01');

        $this->actingAs($admin)->get('/admin/posts?page=2')
            ->assertOk()
            ->assertSee('Berita Uji 01')
            ->assertDontSee('Berita Uji 16');

        $this->actingAs($admin)->get('/admin/posts?q=Simulator')
            ->assertOk()
            ->assertSee('Peresmian Simulator Anjungan Navigasi Digital Generasi Baru')
            ->assertDontSee('Pelayaran Perdana Ekspedisi Riset KRI Latih Nusantara III');
    }

    public function test_semua_halaman_admin_dapat_diakses_admin(): void
    {
        $admin = $this->admin();
        $post = Post::query()->firstOrFail();
        $announcement = Announcement::query()->firstOrFail();
        $program = StudyProgram::query()->firstOrFail();
        $facility = Facility::query()->firstOrFail();
        $course = MaritimeCourse::query()->firstOrFail();
        $schedule = TrainingShipSchedule::query()->firstOrFail();
        $user = $this->editor();

        $urls = [
            '/admin/posts/create',
            '/admin/posts/'.$post->id.'/edit',
            '/admin/announcements/create',
            '/admin/announcements/'.$announcement->id.'/edit',
            '/admin/study-programs/create',
            '/admin/study-programs/'.$program->id.'/edit',
            '/admin/facilities/create',
            '/admin/facilities/'.$facility->id.'/edit',
            '/admin/maritime-courses/create',
            '/admin/maritime-courses/'.$course->id.'/edit',
            '/admin/training-ship-schedules/create',
            '/admin/training-ship-schedules/'.$schedule->id.'/edit',
            '/admin/users/create',
            '/admin/users/'.$user->id.'/edit',
            '/admin/settings',
        ];

        foreach ($urls as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }
}
