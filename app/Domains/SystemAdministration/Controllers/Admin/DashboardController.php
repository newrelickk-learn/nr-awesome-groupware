<?php

namespace App\Domains\SystemAdministration\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Domains\OrganizationUser\Models\Organization;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'organizations' => Organization::count(),
            'messages' => DB::table('messages')->count(),
            'chat_messages' => DB::table('chat_messages')->count(),
            'tasks' => DB::table('tasks')->count(),
            'daily_reports' => DB::table('daily_reports')->count(),
        ];

        return view('domains.admin.dashboard', compact('stats'));
    }
}
