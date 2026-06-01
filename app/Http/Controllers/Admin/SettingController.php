<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.settings.index');
    }

    public function update(Request $request)
    {
        $request->validate([
            'igv_enabled' => 'boolean',
            'igv_rate' => 'required|numeric|min:0|max:100',
        ]);

        Setting::setValue('igv_enabled', $request->boolean('igv_enabled') ? 'true' : 'false');
        Setting::setValue('igv_rate', (string) $request->igv_rate);

        return back()->with('success', 'Configuración actualizada correctamente');
    }
}
