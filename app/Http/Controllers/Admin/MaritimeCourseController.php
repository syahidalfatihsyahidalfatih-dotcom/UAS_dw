<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMaritimeCourseRequest;
use App\Http\Requests\Admin\UpdateMaritimeCourseRequest;
use App\Models\MaritimeCourse;
use App\Services\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaritimeCourseController extends Controller
{
    public function __construct(private readonly ImageStorage $images)
    {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $courses = MaritimeCourse::query()
            ->withCount('trainingShipSchedules')
            ->when($search !== '', fn ($query) => $query->whereLike('name', "%{$search}%"))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.maritime-courses.index', [
            'title' => 'Pelatihan Bahari — Admin UMN',
            'courses' => $courses,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.maritime-courses.create', [
            'title' => 'Tambah Pelatihan Bahari — Admin UMN',
            'course' => new MaritimeCourse(['is_active' => true]),
        ]);
    }

    public function store(StoreMaritimeCourseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = (bool) ($data['is_active'] ?? true);

        if ($request->hasFile('image')) {
            $data['image'] = $this->images->store($request->file('image'), 'courses');
        } else {
            unset($data['image']);
        }

        MaritimeCourse::query()->create($data);

        return redirect()->route('admin.maritime-courses.index')->with('success', 'Pelatihan bahari berhasil ditambahkan.');
    }

    public function edit(MaritimeCourse $maritimeCourse): View
    {
        return view('admin.maritime-courses.edit', [
            'title' => 'Ubah Pelatihan Bahari — Admin UMN',
            'course' => $maritimeCourse,
        ]);
    }

    public function update(UpdateMaritimeCourseRequest $request, MaritimeCourse $maritimeCourse): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        if ($request->hasFile('image')) {
            $data['image'] = $this->images->replace($maritimeCourse->image, $request->file('image'), 'courses');
        } else {
            unset($data['image']);
        }

        $maritimeCourse->update($data);

        return redirect()->route('admin.maritime-courses.index')->with('success', 'Pelatihan bahari berhasil diperbarui.');
    }

    public function destroy(MaritimeCourse $maritimeCourse): RedirectResponse
    {
        $this->images->delete($maritimeCourse->image);
        $maritimeCourse->delete();

        return redirect()->route('admin.maritime-courses.index')->with('success', 'Pelatihan bahari beserta jadwal terkait berhasil dihapus.');
    }
}
