<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScheduleFilterRequest;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\MaritimeCourse;
use App\Models\Post;
use App\Models\Setting;
use App\Models\StudyProgram;
use App\Models\TrainingShipSchedule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Controller halaman publik yang membaca data dari basis data.
 */
class PublicPageController extends Controller
{
    public function home()
    {
        $settings = $this->presentSettings();

        $latestPosts = Post::query()
            ->with('user')
            ->published()
            ->latestPublished()
            ->take(3)
            ->get()
            ->map(fn (Post $post) => $this->presentPost($post))
            ->all();

        $latestAnnouncements = Announcement::query()
            ->published()
            ->latestPublished()
            ->take(3)
            ->get()
            ->map(fn (Announcement $announcement) => $this->presentAnnouncement($announcement))
            ->all();

        return view('public.home', [
            'title' => 'Beranda — Universitas Maritim Nusantara',
            'metaDescription' => $settings['hero_subtitle'],
            'settings' => $settings,
            'latestPosts' => $latestPosts,
            'latestAnnouncements' => $latestAnnouncements,
        ]);
    }

    public function postsIndex()
    {
        $posts = Post::query()
            ->published()
            ->latestPublished()
            ->paginate(9)
            ->through(fn (Post $post) => $this->presentPost($post));

        return view('public.posts.index', [
            'title' => 'Berita Kampus — Universitas Maritim Nusantara',
            'metaDescription' => 'Informasi terkini seputar kegiatan akademik, ekspedisi riset kelautan, dan prestasi sivitas Universitas Maritim Nusantara.',
            'posts' => $posts,
        ]);
    }

    public function postShow(string $slug)
    {
        $post = Post::query()
            ->with('user')
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $otherPosts = Post::query()
            ->published()
            ->where('slug', '!=', $slug)
            ->latestPublished()
            ->take(3)
            ->get()
            ->map(fn (Post $item) => $this->presentPost($item))
            ->all();

        $post = $this->presentPost($post);

        return view('public.posts.show', [
            'title' => $post['title'].' — Universitas Maritim Nusantara',
            'metaDescription' => $post['excerpt'],
            'post' => $post,
            'otherPosts' => $otherPosts,
        ]);
    }

    public function announcementsIndex()
    {
        $announcements = Announcement::query()
            ->published()
            ->latestPublished()
            ->paginate(10)
            ->through(fn (Announcement $announcement) => $this->presentAnnouncement($announcement));

        return view('public.announcements.index', [
            'title' => 'Pengumuman Resmi — Universitas Maritim Nusantara',
            'metaDescription' => 'Pemberitahuan akademik, administrasi registrasi, serta jadwal pelatihan dan pelayaran Universitas Maritim Nusantara.',
            'announcements' => $announcements,
        ]);
    }

    public function announcementShow(string $slug)
    {
        $announcement = Announcement::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $otherAnnouncements = Announcement::query()
            ->published()
            ->where('slug', '!=', $slug)
            ->latestPublished()
            ->take(3)
            ->get()
            ->map(fn (Announcement $item) => $this->presentAnnouncement($item))
            ->all();

        $announcement = $this->presentAnnouncement($announcement);

        return view('public.announcements.show', [
            'title' => $announcement['title'].' — Universitas Maritim Nusantara',
            'metaDescription' => $announcement['excerpt'],
            'announcement' => $announcement,
            'otherAnnouncements' => $otherAnnouncements,
        ]);
    }

    public function visionMission()
    {
        return view('public.vision-mission', [
            'title' => 'Visi & Misi — Universitas Maritim Nusantara',
            'metaDescription' => 'Visi dan misi Universitas Maritim Nusantara dalam penyelenggaraan tridharma perguruan tinggi dan pengembangan sumber daya kelautan nasional.',
            'settings' => $this->presentSettings(),
        ]);
    }

    public function studyPrograms()
    {
        $programs = StudyProgram::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(function (StudyProgram $program) {
                return [
                    'id' => $program->id,
                    'name' => $program->name,
                    'slug' => $program->slug,
                    'degree' => $program->degree,
                    'faculty' => $program->faculty,
                    'description' => $program->description,
                    'icon' => $this->programIcon($program->name),
                    'external_url' => null,
                ];
            })
            ->all();

        return view('public.study-programs.index', [
            'title' => 'Program Studi — Universitas Maritim Nusantara',
            'metaDescription' => 'Pilihan program studi jenjang D3, S1, dan S2 di bidang kelautan, pelayaran, dan teknologi maritim.',
            'programs' => $programs,
        ]);
    }

    public function facilities()
    {
        $facilities = Facility::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(function (Facility $facility) {
                return [
                    'id' => $facility->id,
                    'name' => $facility->name,
                    'slug' => $facility->slug,
                    'description' => $facility->description,
                    'image_url' => $this->imageUrl($facility->image, 'samples/fasilitas-1.png'),
                    'image_alt' => 'Fasilitas '.$facility->name.' Universitas Maritim Nusantara',
                ];
            })
            ->all();

        return view('public.facilities.index', [
            'title' => 'Fasilitas Kampus — Universitas Maritim Nusantara',
            'metaDescription' => 'Sarana praktikum, laboratorium simulasi pelayaran, perpustakaan, armada kapal latih, serta asrama taruna Universitas Maritim Nusantara.',
            'facilities' => $facilities,
        ]);
    }

    public function coursesIndex()
    {
        $courses = MaritimeCourse::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->paginate(9)
            ->through(fn (MaritimeCourse $course) => $this->presentCourse($course));

        return view('public.courses.index', [
            'title' => 'Pelatihan Bahari — Universitas Maritim Nusantara',
            'metaDescription' => 'Program diklat keterampilan kepelautan, keselamatan laut, dan praktik pelayaran singkat bersertifikat resmi.',
            'courses' => $courses,
        ]);
    }

    public function courseShow(string $slug)
    {
        $course = MaritimeCourse::query()
            ->where('is_active', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $schedules = $course->trainingShipSchedules()
            ->with('maritimeCourse')
            ->orderBy('start_date')
            ->orderBy('id')
            ->get()
            ->map(fn (TrainingShipSchedule $schedule) => $this->presentSchedule($schedule))
            ->all();

        $course = $this->presentCourse($course);

        return view('public.courses.show', [
            'title' => $course['name'].' — Universitas Maritim Nusantara',
            'metaDescription' => $course['summary'],
            'course' => $course,
            'schedules' => $schedules,
        ]);
    }

    public function schedulesIndex(ScheduleFilterRequest $request)
    {
        $filters = [
            'month' => $request->validated('month'),
            'status' => $request->validated('status'),
        ];

        $query = TrainingShipSchedule::query()->with('maritimeCourse');

        if ($filters['month'] !== null) {
            // Rentang setengah terbuka agar portabel di MySQL, PostgreSQL, dan SQLite.
            $monthStart = Carbon::createFromFormat('!Y-m', $filters['month'])->startOfMonth();
            $nextMonthStart = $monthStart->copy()->addMonth();

            $query->where('start_date', '>=', $monthStart->toDateString())
                ->where('start_date', '<', $nextMonthStart->toDateString());
        }

        if ($filters['status'] !== null) {
            $query->where('status', $filters['status']);
        }

        $schedules = $query
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (TrainingShipSchedule $schedule) => $this->presentSchedule($schedule));

        return view('public.schedules.index', [
            'title' => 'Jadwal Kapal Latih — Universitas Maritim Nusantara',
            'metaDescription' => 'Informasi keberangkatan, pelatihan terkait, dan status pelayaran armada kapal latih Universitas Maritim Nusantara.',
            'schedules' => $schedules,
            'filters' => $filters,
            'monthOptions' => $this->monthOptions(),
            'statusOptions' => $this->statusOptions(),
        ]);
    }

    // ---------------------------------------------------------------------
    // Penyajian data model menjadi array untuk view
    // ---------------------------------------------------------------------

    private function presentSettings(): array
    {
        $values = Setting::values();
        $rectorName = $values['rector_name'] ?? '';

        return [
            'hero_title' => $values['hero_title'] ?? '',
            'hero_subtitle' => $values['hero_subtitle'] ?? '',
            'rector_name' => $rectorName,
            'rector_title' => $values['rector_title'] ?? '',
            'rector_welcome' => $values['rector_welcome'] ?? '',
            'rector_photo_url' => $this->imageUrl($values['rector_photo'] ?? null, 'samples/rektor.png'),
            'rector_photo_alt' => 'Foto '.($rectorName !== '' ? $rectorName : 'Rektor').', Rektor Universitas Maritim Nusantara',
            'visi' => $values['visi'] ?? '',
            'misi' => $this->parseMission($values['misi'] ?? ''),
            'address' => $values['address'] ?? '',
            'email' => $values['email'] ?? '',
            'phone' => $values['phone'] ?? '',
        ];
    }

    private function parseMission(?string $text): array
    {
        $lines = preg_split('/\R/', trim((string) $text), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return array_map(function (string $line) {
            $parts = explode('|', $line, 2);

            return [
                'title' => trim($parts[0]),
                'description' => trim($parts[1] ?? ''),
            ];
        }, $lines);
    }

    private function presentPost(Post $post): array
    {
        $excerpt = $post->excerpt ?: Str::limit($this->plainText($post->body), 160);

        return [
            'id' => $post->id,
            'slug' => $post->slug,
            'title' => $post->title,
            'excerpt' => $excerpt,
            'body' => $this->splitParagraphs($post->body),
            'cover_url' => $this->imageUrl($post->cover_image, 'samples/berita-1.png'),
            'cover_alt' => 'Sampul berita: '.$post->title,
            'cover_caption' => null,
            'published_label' => $this->formatDate($post->published_at),
            'author' => $post->user?->name ?? 'Redaksi Universitas Maritim Nusantara',
        ];
    }

    private function presentAnnouncement(Announcement $announcement): array
    {
        return [
            'id' => $announcement->id,
            'slug' => $announcement->slug,
            'title' => $announcement->title,
            'excerpt' => Str::limit($this->plainText($announcement->body), 160),
            'body' => $this->splitParagraphs($announcement->body),
            'priority' => $announcement->priority,
            'published_label' => $this->formatDate($announcement->published_at),
        ];
    }

    private function presentCourse(MaritimeCourse $course): array
    {
        return [
            'id' => $course->id,
            'slug' => $course->slug,
            'name' => $course->name,
            'summary' => $course->summary ?? '',
            'description' => $course->description,
            'duration_days' => $course->duration_days,
            'requirements' => $this->splitLines($course->requirements),
            'image_url' => $this->imageUrl($course->image, 'samples/keselamatan-laut.jpg'),
            'image_alt' => 'Ilustrasi pelatihan '.$course->name,
        ];
    }

    private function presentSchedule(TrainingShipSchedule $schedule): array
    {
        $startDate = Carbon::parse($schedule->start_date);
        $endDate = Carbon::parse($schedule->end_date);
        $course = $schedule->maritimeCourse;

        return [
            'id' => $schedule->id,
            'course_slug' => $course?->slug,
            'course_name' => $course?->name ?? '-',
            'ship_name' => $schedule->ship_name,
            'departure_port' => $schedule->departure_port,
            'capacity' => $schedule->capacity,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'status' => $schedule->status,
            'notes' => $schedule->notes,
            'month' => $startDate->format('Y-m'),
            'date_label' => $this->formatDateRange($startDate->toDateString(), $endDate->toDateString()),
        ];
    }

    private function monthOptions(): array
    {
        return TrainingShipSchedule::query()
            ->orderByDesc('start_date')
            ->pluck('start_date')
            ->map(fn ($date) => Carbon::parse($date)->format('Y-m'))
            ->unique()
            ->mapWithKeys(function (string $month) {
                $label = Carbon::createFromFormat('!Y-m', $month)->locale('id')->translatedFormat('F Y');

                return [$month => $label];
            })
            ->all();
    }

    private function statusOptions(): array
    {
        return [
            'dijadwalkan' => 'Dijadwalkan',
            'berlangsung' => 'Berlangsung',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];
    }

    private function programIcon(string $name): string
    {
        return match (true) {
            Str::contains($name, ['Nautika', 'Pelayaran']) => 'explore',
            Str::contains($name, 'Teknika') => 'precision_manufacturing',
            Str::contains($name, 'Perkapalan') => 'engineering',
            Str::contains($name, 'Oseanografi') => 'water',
            Str::contains($name, ['Kepelabuhanan', 'Logistik']) => 'local_shipping',
            default => 'school',
        };
    }

    private function imageUrl(?string $path, string $fallback): string
    {
        if ($path !== null && $path !== '' && Storage::exists($path)) {
            return Storage::url($path);
        }

        if (Storage::exists($fallback)) {
            return Storage::url($fallback);
        }

        $placeholder = '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="450">'
            .'<rect width="100%" height="100%" fill="#0b2c4d"/>'
            .'<text x="50%" y="50%" fill="#ffffff" font-family="sans-serif" font-size="28" text-anchor="middle">Gambar belum tersedia</text>'
            .'</svg>';

        return 'data:image/svg+xml;charset=UTF-8,'.rawurlencode($placeholder);
    }

    private function plainText(?string $text): string
    {
        return trim((string) preg_replace('/\s+/', ' ', strip_tags((string) $text)));
    }

    private function splitParagraphs(?string $text): array
    {
        $text = trim((string) $text);

        if ($text === '') {
            return [];
        }

        return preg_split('/\R{2,}/', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    }

    private function splitLines(?string $text): array
    {
        $text = trim((string) $text);

        if ($text === '') {
            return [];
        }

        return preg_split('/\R/', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    }

    // ---------------------------------------------------------------------
    // Pemformatan tanggal Indonesia
    // ---------------------------------------------------------------------

    private function formatDate(Carbon|string|null $date): string
    {
        if ($date === null) {
            return '-';
        }

        return Carbon::parse($date)->locale('id')->translatedFormat('j F Y');
    }

    private function formatDateRange(string $startDate, string $endDate): string
    {
        $start = Carbon::parse($startDate)->locale('id');
        $end = Carbon::parse($endDate)->locale('id');

        if ($start->isSameDay($end)) {
            return $start->translatedFormat('j F Y');
        }

        if ($start->year === $end->year && $start->month === $end->month) {
            return $start->translatedFormat('j').' – '.$end->translatedFormat('j F Y');
        }

        if ($start->year === $end->year) {
            return $start->translatedFormat('j F').' – '.$end->translatedFormat('j F Y');
        }

        return $start->translatedFormat('j F Y').' – '.$end->translatedFormat('j F Y');
    }
}
