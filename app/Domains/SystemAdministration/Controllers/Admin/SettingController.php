<?php

namespace App\Domains\SystemAdministration\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Domains\SystemAdministration\Models\SystemSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'app_name' => SystemSetting::get('app_name', 'NR Awesome Groupware'),
            'app_description' => SystemSetting::get('app_description', '社内グループウェア'),
        ];

        return view('domains.admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'required|string|max:255',
            'app_description' => 'nullable|string|max:500',
        ]);

        SystemSetting::set('app_name', $validated['app_name']);
        SystemSetting::set('app_description', $validated['app_description'] ?? '');

        return redirect()->route('admin.settings.index')
            ->with('success', 'システム設定を保存しました。');
    }
}
