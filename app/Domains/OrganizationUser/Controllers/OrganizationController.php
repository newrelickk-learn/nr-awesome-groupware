<?php

namespace App\Domains\OrganizationUser\Controllers;

use App\Domains\OrganizationUser\Models\Organization;
use App\Domains\OrganizationUser\Requests\StoreOrganizationRequest;
use App\Domains\OrganizationUser\Requests\UpdateOrganizationRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function index(): View
    {
        $organizations = Organization::with('parent')->orderBy('name')->get();
        return view('domains.organization-user.organizations.index', compact('organizations'));
    }

    public function create(): View
    {
        $parents = Organization::orderBy('name')->get();
        return view('domains.organization-user.organizations.create', compact('parents'));
    }

    public function store(StoreOrganizationRequest $request): RedirectResponse
    {
        Organization::create($request->validated());
        return redirect()->route('organizations.index')->with('success', '組織を作成しました。');
    }

    public function show(Organization $organization): View
    {
        $organization->load(['parent', 'children', 'users']);
        return view('domains.organization-user.organizations.show', compact('organization'));
    }

    public function edit(Organization $organization): View
    {
        $parents = Organization::where('id', '!=', $organization->id)->orderBy('name')->get();
        return view('domains.organization-user.organizations.edit', compact('organization', 'parents'));
    }

    public function update(UpdateOrganizationRequest $request, Organization $organization): RedirectResponse
    {
        $organization->update($request->validated());
        return redirect()->route('organizations.show', $organization)->with('success', '組織を更新しました。');
    }

    public function destroy(Organization $organization): RedirectResponse
    {
        $organization->delete();
        return redirect()->route('organizations.index')->with('success', '組織を削除しました。');
    }
}
