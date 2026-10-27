<?php

namespace App\Domains\SystemAdministration\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;

class DemoDataController extends Controller
{
    public function generate()
    {
        try {
            Artisan::call('db:seed', ['--class' => 'DemoDataSeeder']);
            return redirect()->route('admin.demo-data.index')
                ->with('success', 'デモデータを生成しました。');
        } catch (\Throwable $e) {
            return redirect()->route('admin.demo-data.index')
                ->with('error', 'デモデータの生成に失敗しました: ' . $e->getMessage());
        }
    }
}
