<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Models\Setting;
use App\Services\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(private readonly ImageStorage $images)
    {
    }

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'title' => 'Pengaturan Situs — Admin UMN',
            'settings' => Setting::values(),
        ]);
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['rector_photo']);

        if ($request->hasFile('rector_photo')) {
            $oldPhoto = Setting::query()->where('key', 'rector_photo')->value('value');
            $data['rector_photo'] = $this->images->replace($oldPhoto, $request->file('rector_photo'), 'settings');
        }

        foreach ($data as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value],
            );
        }

        return redirect()->route('admin.settings.edit')->with('success', 'Pengaturan situs berhasil disimpan.');
    }
}
