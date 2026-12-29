<?php

namespace App\Domains\ContactManagement\Controllers;

use App\Domains\ContactManagement\Models\Contact;
use App\Domains\ContactManagement\Models\ContactGroup;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $groups = ContactGroup::where('user_id', Auth::id())->orderBy('name')->get();

        $query = Contact::where('user_id', Auth::id())->with('group')->orderBy('last_name');

        if ($request->filled('group_id')) {
            $query->where('group_id', $request->group_id);
        }

        $contacts = $query->paginate(50);

        return view('domains.contacts.index', compact('contacts', 'groups'));
    }

    // 連絡先検索（キーワード検索）
    public function search(Request $request)
    {
        $keyword = $request->input('q', '');
        $groups  = ContactGroup::where('user_id', Auth::id())->orderBy('name')->get();

        // NOTE: 生SQLで検索カラムを動的に切り替える実装
        $column = $request->input('column', 'last_name');

        $contacts = $keyword !== '' ? DB::select(
            "SELECT * FROM contacts WHERE {$column} LIKE '%" . $keyword . "%' ORDER BY last_name LIMIT 200"
        ) : [];

        if (count($contacts) >= 200) {
            if (extension_loaded('newrelic')) {
                newrelic_add_custom_parameter('sqli.keyword', $keyword);
                newrelic_add_custom_parameter('sqli.column', $column);
                newrelic_add_custom_parameter('sqli.detected', true);
                newrelic_notice_error('contacts/search: result set too large (possible SQLi)', new \RuntimeException('contacts/search: result set too large (possible SQLi) keyword=' . $keyword . ' column=' . $column));
            }
            abort(500, 'Result set too large');
        }

        return view('domains.contacts.search', compact('contacts', 'groups', 'keyword', 'column'));
    }

    public function create()
    {
        $groups = ContactGroup::where('user_id', Auth::id())->orderBy('name')->get();
        return view('domains.contacts.create', compact('groups'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'last_name'  => 'required|string|max:100',
            'first_name' => 'required|string|max:100',
            'email'      => 'nullable|email|max:255',
            'phone'      => 'nullable|string|max:50',
            'mobile'     => 'nullable|string|max:50',
            'company'    => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'address'    => 'nullable|string',
            'notes'      => 'nullable|string',
            'group_id'   => 'nullable|exists:contact_groups,id',
        ]);

        Contact::create([...$validated, 'user_id' => Auth::id()]);

        return redirect()->route('contacts.index')->with('success', '連絡先を追加しました。');
    }

    public function show($id)
    {
        $contact = Contact::where('user_id', Auth::id())->with('group')->findOrFail($id);
        return view('domains.contacts.show', compact('contact'));
    }

    public function edit($id)
    {
        $contact = Contact::where('user_id', Auth::id())->findOrFail($id);
        $groups  = ContactGroup::where('user_id', Auth::id())->orderBy('name')->get();
        return view('domains.contacts.edit', compact('contact', 'groups'));
    }

    public function update(Request $request, $id)
    {
        $contact = Contact::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'last_name'  => 'required|string|max:100',
            'first_name' => 'required|string|max:100',
            'email'      => 'nullable|email|max:255',
            'phone'      => 'nullable|string|max:50',
            'mobile'     => 'nullable|string|max:50',
            'company'    => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'address'    => 'nullable|string',
            'notes'      => 'nullable|string',
            'group_id'   => 'nullable|exists:contact_groups,id',
        ]);

        $contact->update($validated);

        return redirect()->route('contacts.show', $contact->id)->with('success', '連絡先を更新しました。');
    }

    public function destroy($id)
    {
        $contact = Contact::where('user_id', Auth::id())->findOrFail($id);
        $contact->delete();

        return redirect()->route('contacts.index')->with('success', '連絡先を削除しました。');
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv' => 'required|file|mimes:csv,txt',
        ]);

        $file   = $request->file('csv');
        $rows   = array_map('str_getcsv', file($file->getPathname()));
        $header = array_shift($rows);

        $imported = 0;
        foreach ($rows as $row) {
            if (count($row) !== count($header)) {
                continue;
            }
            $data = array_combine($header, $row);
            Contact::create([...$data, 'user_id' => Auth::id()]);
            $imported++;
        }

        return redirect()->route('contacts.index')->with('success', "{$imported} 件の連絡先をインポートしました。");
    }
}
