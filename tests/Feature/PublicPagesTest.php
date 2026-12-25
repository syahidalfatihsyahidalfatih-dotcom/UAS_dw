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
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    private string $seedPassword;

    protected function setUp(): void
    {
        parent::setUp();

        // Pengujian tidak bergantung pada hasil build aset Vite.
        $this->withoutVite();

        // Password acak khusus lingkungan pengujian, bukan password akun seeder.
        $this->seedPassword = Str::random(32);
        putenv('SEED_PASSWORD='.$this->seedPassword);
        $_ENV['SEED_PASSWORD'] = $this->seedPassword;
        $_SERVER['SEED_PASSWORD'] = $this->seedPassword;

        $this->seed();
    }

    public function test_seeder_mengisi_akun_dan_konten_awal(): void
    {
        $admin = User::query()->where('email', 'admin@umn-maritim.ac.id')->firstOrFail();
        $editor = User::query()->where('email', 'editor@umn-maritim.ac.id')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertSame('editor', $editor->role);
        $this->assertTrue(Hash::check($this->seedPassword, $admin->password));
        $this->assertTrue(Hash::check($this->seedPassword, $editor->password));
        $this->assertSame(1, User::query()->where('role', 'admin')->count());
        $this->assertSame(1, User::query()->where('role', 'editor')->count());

        $this->assertGreaterThanOrEqual(12, Post::query()->count());
        $this->assertGreaterThanOrEqual(8, Announcement::query()->count());
        $this->assertGreaterThanOrEqual(6, StudyProgram::query()->count());
        $this->assertGreaterThanOrEqual(6, Facility::query()->count());
        $this->assertGreaterThanOrEqual(8, MaritimeCourse::query()->count());
        $this->assertGreaterThanOrEqual(15, TrainingShipSchedule::query()->count());
    }

    public function test_slug_dibuat_otomatis_dan_menambahkan_angka_bila_bentrok(): void
    {
        $editor = User::query()->where('email', 'editor@umn-maritim.ac.id')->firstOrFail();

        $first = Post::query()->create([
            'user_id' => $editor->id,
            'title' => 'Ekspedisi Laut Dalam Nusantara',
            'body' => 'Isi berita pertama.',
            'status' => 'draft',
        ]);

        $second = Post::query()->create([
            'user_id' => $editor->id,
            'title' => 'Ekspedisi Laut Dalam Nusantara',
            'body' => 'Isi berita kedua.',
            'status' => 'draft',
        ]);

        $this->assertSame('ekspedisi-laut-dalam-nusantara', $first->slug);
        $this->assertSame('ekspedisi-laut-dalam-nusantara-2', $second->slug);
    }

    public function test_factory_dan_relasi_pelatihan_jadwal_berfungsi(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();
        $program = StudyProgram::factory()->create();
        $facility = Facility::factory()->create();
        $setting = Setting::factory()->create();
        $post = Post::factory()->create();
        $announcement = Announcement::factory()->create();
        $course = MaritimeCourse::factory()->create();
        $schedule = TrainingShipSchedule::factory()->create([
            'maritime_course_id' => $course->id,
        ]);

        $this->assertSame('admin', $admin->role);
        $this->assertSame('editor', $editor->role);
        $this->assertNotEmpty($program->slug);
        $this->assertNotEmpty($facility->slug);
        $this->assertNotEmpty($setting->key);
        $this->assertNotEmpty($post->slug);
        $this->assertNotEmpty($announcement->slug);
        $this->assertNotEmpty($course->slug);
        $this->assertTrue($schedule->maritimeCourse->is($course));
        $this->assertTrue($course->trainingShipSchedules()->whereKey($schedule->id)->exists());
    }

    public function test_beranda_menampilkan_konten_utama(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Universitas Maritim Nusantara');
        $response->assertSee('Sambutan Rektor');
        $response->assertSee('Berita Terbaru');
        $response->assertSee('Pengumuman Terbaru');
        $response->assertSee('Pelayaran Perdana Ekspedisi Riset KRI Latih Nusantara III');
        $response->assertSee('Batas Akhir Pendaftaran Pelatihan Keselamatan Laut Gelombang I');
        $response->assertSee('18 Desember 2026');
        $response->assertSee('22 Desember 2026');
        $response->assertSee('Penting');
    }

    public function test_semua_halaman_daftar_publik_dapat_diakses(): void
    {
        $pages = [
            '/berita' => 'Berita Kampus',
            '/pengumuman' => 'Pengumuman Resmi',
            '/visi-misi' => 'Visi & Misi',
            '/program-studi' => 'Program Studi',
            '/fasilitas' => 'Fasilitas Kampus',
            '/pelatihan-bahari' => 'Pelatihan Bahari',
            '/jadwal-kapal-latih' => 'Jadwal Kapal Latih',
        ];

        foreach ($pages as $url => $heading) {
            $this->get($url)
                ->assertOk()
                ->assertSee($heading)
                ->assertSee('Universitas Maritim Nusantara');
        }
    }

    public function test_detail_berita_menampilkan_isi_dan_berita_lainnya(): void
    {
        $response = $this->get('/berita/pelayaran-perdana-ekspedisi-riset-kri-latih-nusantara-iii');

        $response->assertOk();
        $response->assertSee('Pelayaran Perdana Ekspedisi Riset KRI Latih Nusantara III');
        $response->assertSee('18 Desember 2026');
        $response->assertSee('Oleh: Humas &amp; Publikasi UMN', false);
        $response->assertSee('Kembali ke Daftar Berita');
        $response->assertSee('Berita Lainnya');
        $response->assertSee('Peresmian Simulator Anjungan Navigasi Digital Generasi Baru');
    }

    public function test_slug_berita_dan_pelatihan_yang_tidak_dikenal_menghasilkan_404(): void
    {
        $this->get('/berita/slug-yang-tidak-ada')->assertNotFound();
        $this->get('/pelatihan-bahari/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_daftar_dan_detail_pengumuman_dapat_diakses(): void
    {
        $this->get('/pengumuman')
            ->assertOk()
            ->assertSee('Batas Akhir Pendaftaran Pelatihan Keselamatan Laut Gelombang I')
            ->assertSee('Penting');

        $this->get('/pengumuman/batas-akhir-pendaftaran-pelatihan-keselamatan-laut-gelombang-i')
            ->assertOk()
            ->assertSee('Kembali ke Daftar Pengumuman')
            ->assertSee('Pengumuman Lainnya')
            ->assertSee('10 Januari 2027');

        $this->get('/pengumuman/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_paginasi_berita_dan_pengumuman_menampilkan_halaman_kedua(): void
    {
        $this->get('/berita?page=2')
            ->assertOk()
            ->assertSee('Pelantikan Pengurus Badan Eksekutif Mahasiswa Periode 2026/2027')
            ->assertDontSee('Pelayaran Perdana Ekspedisi Riset KRI Latih Nusantara III');

        $this->get('/pengumuman?page=2')
            ->assertOk()
            ->assertSee('Pengumuman Hasil Seleksi Beasiswa Prestasi Maritim 2026')
            ->assertDontSee('Batas Akhir Pendaftaran Pelatihan Keselamatan Laut Gelombang I');
    }

    public function test_detail_pelatihan_menampilkan_persyaratan_dan_jadwal_terkait(): void
    {
        $response = $this->get('/pelatihan-bahari/diklat-dasar-keselamatan-laut-bst');

        $response->assertOk();
        $response->assertSee('Diklat Dasar Keselamatan Laut (BST)');
        $response->assertSee('Durasi: 14 hari');
        $response->assertSee('Persyaratan Peserta');
        $response->assertSee('Mampu berenang dasar minimal jarak 50 meter.');
        $response->assertSee('Jadwal Kapal Latih Terkait');
        $response->assertSee('KRI Latih Nusantara III');
        $response->assertSee('12 – 26 Januari 2027');
        $response->assertSee('Dijadwalkan');
    }

    public function test_jadwal_dapat_disaring_berdasarkan_bulan(): void
    {
        $response = $this->get('/jadwal-kapal-latih?month=2027-01');

        $response->assertOk();
        $response->assertSee('12 – 26 Januari 2027');
        $response->assertSee('18 – 29 Januari 2027');
        $response->assertDontSee('2 – 15 Februari 2027');
        $response->assertDontSee('1 – 12 Desember 2026');
    }

    public function test_jadwal_dapat_disaring_berdasarkan_status_dan_kombinasi_filter(): void
    {
        $this->get('/jadwal-kapal-latih?status=dijadwalkan')
            ->assertOk()
            ->assertSee('12 – 26 Januari 2027')
            ->assertSee('20 – 30 Januari 2027')
            ->assertSee('2 – 15 Februari 2027')
            ->assertSee('8 – 12 Februari 2027')
            ->assertDontSee('5 – 11 Januari 2027')
            ->assertDontSee('18 – 29 Januari 2027');

        $this->get('/jadwal-kapal-latih?month=2027-02&status=dijadwalkan')
            ->assertOk()
            ->assertSee('2 – 15 Februari 2027')
            ->assertSee('8 – 12 Februari 2027')
            ->assertDontSee('12 – 26 Januari 2027')
            ->assertDontSee('20 – 30 Januari 2027');
    }

    public function test_filter_jadwal_tidak_valid_diabaikan_dan_keadaan_kosong_ditampilkan(): void
    {
        $this->get('/jadwal-kapal-latih?month=2026-13&status=tidak-ada')
            ->assertOk()
            ->assertSee('12 – 26 Januari 2027');

        $this->get('/jadwal-kapal-latih?month=2027-03')
            ->assertOk()
            ->assertSee('Belum ada jadwal yang sesuai filter')
            ->assertSee('Reset Filter');
    }

    public function test_paginasi_jadwal_menampilkan_halaman_kedua(): void
    {
        $this->get('/jadwal-kapal-latih?page=2')
            ->assertOk()
            ->assertSee('10 – 13 Oktober 2026')
            ->assertSee('8 – 10 September 2026')
            ->assertDontSee('12 – 26 Januari 2027');
    }

    public function test_semua_gambar_pada_halaman_publik_memiliki_alt(): void
    {
        $urls = [
            '/',
            '/berita',
            '/berita/pelayaran-perdana-ekspedisi-riset-kri-latih-nusantara-iii',
            '/fasilitas',
            '/pelatihan-bahari',
            '/pelatihan-bahari/diklat-dasar-keselamatan-laut-bst',
        ];

        foreach ($urls as $url) {
            $html = $this->get($url)->assertOk()->getContent();

            preg_match_all('/<img\b[^>]*>/i', $html, $matches);

            $this->assertNotEmpty($matches[0], "Halaman {$url} seharusnya memiliki gambar.");

            foreach ($matches[0] as $imageTag) {
                $this->assertMatchesRegularExpression(
                    '/\balt\s*=\s*"[^"]+"/i',
                    $imageTag,
                    "Gambar pada halaman {$url} tidak memiliki atribut alt: {$imageTag}",
                );
            }
        }
    }
}
