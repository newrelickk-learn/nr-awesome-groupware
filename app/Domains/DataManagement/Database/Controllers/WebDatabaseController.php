<?php

namespace App\Domains\DataManagement\Database\Controllers;

use App\Domains\DataManagement\Database\Models\WebDatabase;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WebDatabaseController extends Controller
{
    public function index()
    {
        $databases = WebDatabase::with('user')->latest()->get();
        return view('domains.database.index', compact('databases'));
    }

    public function create()
    {
        return view('domains.database.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $database = WebDatabase::create([
            'name' => $request->name,
            'description' => $request->description,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('databases.show', $database->id)
            ->with('success', 'データベースを作成しました。');
    }

    public function show($id)
    {
        $database = WebDatabase::with(['fields', 'records.creator'])->findOrFail($id);
        return view('domains.database.show', compact('database'));
    }

    public function edit($id)
    {
        $database = WebDatabase::findOrFail($id);
        return view('domains.database.edit', compact('database'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $database = WebDatabase::findOrFail($id);
        $database->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('databases.show', $database->id)
            ->with('success', 'データベースを更新しました。');
    }

    public function destroy($id)
    {
        $database = WebDatabase::findOrFail($id);
        $database->delete();

        return redirect()->route('databases.index')
            ->with('success', 'データベースを削除しました。');
    }

    public function import(Request $request, $id)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt',
        ]);

        $database = WebDatabase::with('fields')->findOrFail($id);

        $file = $request->file('csv_file');
        $handle = fopen($file->getPathname(), 'r');

        $headers = fgetcsv($handle);
        if (!$headers) {
            fclose($handle);
            return back()->with('error', 'CSVファイルが空です。');
        }

        $headers = array_map('trim', $headers);
        $count = 0;

        while (($row = fgetcsv($handle)) !== false) {
            $data = [];
            foreach ($headers as $index => $header) {
                $data[$header] = $row[$index] ?? '';
            }

            $database->records()->create([
                'data' => $data,
                'created_by' => auth()->id(),
            ]);
            $count++;
        }

        fclose($handle);

        return redirect()->route('databases.show', $database->id)
            ->with('success', "{$count}件のレコードをインポートしました。");
    }
}
