<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Support\SettingsStore;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $settings = SettingsStore::all();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'nullable|string|max:255',
            'currency_symbol' => 'nullable|string|max:8',
            'tagline' => 'nullable|string|max:255',
            'footer_text' => 'nullable|string|max:255',
            'primary_color' => ['nullable', 'regex:/^#([A-Fa-f0-9]{6})$/'],
            'timezone' => 'nullable|string|max:100',
            'locale' => 'nullable|string|max:10',
            'support_email' => 'nullable|email|max:255',
            'support_phone' => 'nullable|string|max:50',
            'logo' => 'nullable|image|max:2048',
        ]);

        $payload = $validated;
        unset($payload['logo']);

        if ($request->hasFile('logo')) {
            $existingPath = SettingsStore::get('logo_path');
            if ($existingPath && Storage::disk('public')->exists($existingPath)) {
                Storage::disk('public')->delete($existingPath);
            }

            $logo = $request->file('logo');
            $fileName = 'logo-' . time() . '.' . $logo->getClientOriginalExtension();
            $storedPath = $logo->storeAs('settings', $fileName, 'public');
            $payload['logo_path'] = $storedPath;
        }

        SettingsStore::update($payload);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Settings updated successfully!');
    }
}
