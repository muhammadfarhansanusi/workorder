<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    /**
     * Menampilkan daftar semua kategori (Settings dengan key 'kategori').
     */
    public function index()
    {
        $categories = Setting::where('key', 'kategori')->orderBy('value')->get();
        $generalSettings = Setting::where('key', '!=', 'kategori')->get()->keyBy('key');

        return view('settings.index', compact('categories', 'generalSettings'));
    }

    /**
     * Tidak dipakai, langsung redirect ke index.
     */
    public function create()
    {
        return redirect()->route('settings.index');
    }

    /**
     * Menyimpan kategori baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'value' => [
                'required',
                'string',
                'max:255',
                Rule::unique('settings')->where(function ($query) use ($request) {
                    return $query->where('key', 'kategori')->where('value', $request->value);
                }),
            ],
        ], [
            'value.unique' => 'Kategori ini sudah ada.',
        ]);

        Setting::create([
            'key'   => 'kategori',
            'value' => $request->value,
        ]);

        return redirect()->back()->with('success', 'Kategori "' . $request->value . '" berhasil ditambahkan.');
    }

    /**
     * Tidak dipakai.
     */
    public function show(Setting $setting)
    {
        abort(404);
    }

    /**
     * Menampilkan form edit kategori.
     */
    public function edit(Setting $setting)
    {
        if ($setting->key !== 'kategori') {
            return redirect()->route('settings.index')
                ->with('error', 'Item ini bukan kategori.');
        }

        return view('settings.edit', compact('setting'));
    }

    /**
     * Update kategori
     */
    public function update(Request $request, Setting $setting)
    {
        if ($setting->key !== 'kategori') {
            return redirect()->route('settings.index')
                ->with('error', 'Item ini tidak dapat diperbarui sebagai kategori.');
        }

        $request->validate([
            'value' => [
                'required',
                'string',
                'max:255',
                Rule::unique('settings')
                    ->where(fn($q) => $q->where('key', 'kategori'))
                    ->ignore($setting->id),
            ],
        ], [
            'value.unique' => 'Kategori ini sudah ada.',
        ]);

        $setting->update([
            'value' => $request->value
        ]);

        return redirect()->route('settings.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Hapus kategori.
     */
    public function destroy(Setting $setting)
    {
        if ($setting->key !== 'kategori') {
            return redirect()->back()
                ->with('error', 'Item yang Anda coba hapus bukan kategori.');
        }

        $setting->delete();

        return redirect()->back()->with('success', 'Kategori berhasil dihapus.');
    }

    /**
     * Update general settings seperti site_name, admin_email, dll.
     */
    public function updateGeneralSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'site_name' => 'nullable|string|max:255',
            'admin_email' => 'nullable|email|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal memperbarui pengaturan umum.');
        }

        foreach ($request->all() as $key => $value) {
            if (!in_array($key, ['_token', '_method', 'value'])) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }
        }

        return redirect()->back()->with('success', 'Pengaturan umum berhasil diperbarui.');
    }
}
