<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\SettingService;
use App\Traits\HandlesPublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SettingController extends Controller
{
    use HandlesPublicUpload;

    public function index(): View
    {
        $groupedSettings = Setting::query()
            ->orderBy('id')
            ->get()
            ->groupBy('group');

        return view('admin.settings.index', compact('groupedSettings'));
    }

    /**
     * Perbarui pengaturan identitas website, sambutan, slide foto Ketua RW, maps, dan kontak.
     */
    public function update(Request $request, SettingService $settingService): RedirectResponse
    {
        $settings = Setting::all()->keyBy('key');
        $rules = [
            'ketua_rw_new_slides.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'ketua_rw_slide_captions.*' => ['nullable', 'string', 'max:160'],
            'ketua_rw_delete_slides.*' => ['nullable', 'string'],
        ];

        foreach ($settings as $key => $setting) {
            if ($key === 'ketua_rw_slides') {
                continue;
            }
            if ($setting->type === 'image') {
                $rules["files.{$key}"] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'];
            } elseif ($setting->type === 'url') {
                $rules["values.{$key}"] = ['nullable', 'url', 'max:1000'];
            } elseif ($setting->type === 'email') {
                $rules["values.{$key}"] = ['nullable', 'email', 'max:150'];
            } else {
                $rules["values.{$key}"] = ['nullable', 'string', 'max:5000'];
            }
        }

        $request->validate($rules);

        $values = $request->input('values', []);

        foreach ($settings as $key => $setting) {
            if ($key === 'ketua_rw_slides') {
                $this->syncKetuaRwSlides($request, $setting);
                continue;
            }

            if ($setting->type === 'image') {
                if ($request->hasFile("files.{$key}")) {
                    $newPath = $this->replacePublicFile($request->file("files.{$key}"), $setting->value, 'settings');
                    $setting->update(['value' => $newPath, 'updated_by' => Auth::id()]);
                }
                continue;
            }

            if (array_key_exists($key, $values)) {
                $setting->update([
                    'value' => $values[$key],
                    'updated_by' => Auth::id(),
                ]);
            }
        }

        $settingService->clearCache();

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan identitas dan konten website berhasil diperbarui.');
    }

    /**
     * Kelola tambah, sunting keterangan, dan hapus slide foto Ketua RW.
     */
    private function syncKetuaRwSlides(Request $request, Setting $setting): void
    {
        $hasSlideInputs = $request->has('ketua_rw_slide_captions')
            || $request->has('ketua_rw_delete_slides')
            || $request->hasFile('ketua_rw_new_slides');

        if (!$hasSlideInputs) {
            return;
        }

        $current = json_decode((string) $setting->value, true);
        if (!is_array($current)) {
            $current = [];
        }

        $deletePaths = $request->input('ketua_rw_delete_slides', []);
        $captions = $request->input('ketua_rw_slide_captions', []);
        $updated = [];

        foreach ($current as $idx => $item) {
            $path = (string) ($item['path'] ?? '');
            if ($path === '') {
                continue;
            }

            if (in_array($path, $deletePaths, true)) {
                $this->deletePublicFile($path);
                continue;
            }

            $updated[] = [
                'path' => $path,
                'caption' => (string) ($captions[$idx] ?? ($item['caption'] ?? '')),
            ];
        }

        if ($request->hasFile('ketua_rw_new_slides')) {
            foreach ($request->file('ketua_rw_new_slides') as $file) {
                if (!$file) {
                    continue;
                }
                $stored = $file->store('settings/ketua_slides', 'public');
                $updated[] = [
                    'path' => $stored,
                    'caption' => 'Kegiatan Ketua RW 01',
                ];
            }
        }

        $setting->update([
            'value' => json_encode(array_values($updated), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'updated_by' => Auth::id(),
        ]);
    }
}
