<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTrainingShipScheduleRequest;
use App\Http\Requests\Admin\UpdateTrainingShipScheduleRequest;
use App\Models\MaritimeCourse;
use App\Models\TrainingShipSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingShipScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = $request->query('status');
        $validStatus = in_array($status, ['dijadwalkan', 'berlangsung', 'selesai', 'dibatalkan'], true) ? $status : null;

        $schedules = TrainingShipSchedule::query()
            ->with('maritimeCourse')
            ->when($search !== '', fn ($query) => $query->whereLike('ship_name', "%{$search}%"))
            ->when($validStatus !== null, fn ($query) => $query->where('status', $validStatus))
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.training-ship-schedules.index', [
            'title' => 'Jadwal Kapal Latih — Admin UMN',
            'schedules' => $schedules,
            'search' => $search,
            'statusFilter' => $validStatus,
        ]);
    }

    public function create(): View
    {
        return view('admin.training-ship-schedules.create', [
            'title' => 'Tambah Jadwal Kapal Latih — Admin UMN',
            'schedule' => new TrainingShipSchedule(['status' => 'dijadwalkan', 'capacity' => 30]),
            'courses' => MaritimeCourse::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreTrainingShipScheduleRequest $request): RedirectResponse
    {
        TrainingShipSchedule::query()->create($request->validated());

        return redirect()->route('admin.training-ship-schedules.index')->with('success', 'Jadwal kapal latih berhasil ditambahkan.');
    }

    public function edit(TrainingShipSchedule $trainingShipSchedule): View
    {
        return view('admin.training-ship-schedules.edit', [
            'title' => 'Ubah Jadwal Kapal Latih — Admin UMN',
            'schedule' => $trainingShipSchedule,
            'courses' => MaritimeCourse::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateTrainingShipScheduleRequest $request, TrainingShipSchedule $trainingShipSchedule): RedirectResponse
    {
        $trainingShipSchedule->update($request->validated());

        return redirect()->route('admin.training-ship-schedules.index')->with('success', 'Jadwal kapal latih berhasil diperbarui.');
    }

    public function destroy(TrainingShipSchedule $trainingShipSchedule): RedirectResponse
    {
        $trainingShipSchedule->delete();

        return redirect()->route('admin.training-ship-schedules.index')->with('success', 'Jadwal kapal latih berhasil dihapus.');
    }
}
