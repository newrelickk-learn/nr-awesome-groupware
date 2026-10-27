<?php

namespace App\Domains\SystemAdministration\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Domains\OrganizationUser\Models\Organization;

class OrganizationController extends Controller
{
    public function index()
    {
        $organizations = Organization::withCount('users')->orderBy('name')->get();
        return view('domains.admin.organizations.index', compact('organizations'));
    }
}
