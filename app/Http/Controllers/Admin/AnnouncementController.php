<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAnnouncementRequest;
use App\Http\Requests\Admin\UpdateAnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $announcements = Announcement::query()
            ->with('user')
            ->when($search !== '', fn ($query) => $query->whereLike('title', "%{$search}%"))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.announcements.index', [
            'title' => 'Manajemen Pengumuman — Admin UMN',
            'announcements' => $announcements,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.announcements.create', [
            'title' => 'Tambah Pengumuman — Admin UMN',
            'announcement' => new Announcement(['status' => 'draft', 'priority' => 'normal']),
        ]);
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        Announcement::query()->create($data);

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', [
            'title' => 'Ubah Pengumuman — Admin UMN',
            'announcement' => $announcement,
        ]);
    }

    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $announcement->update($request->validated());

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
