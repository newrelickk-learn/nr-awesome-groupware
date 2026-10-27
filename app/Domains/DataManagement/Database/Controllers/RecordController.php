<?php

namespace App\Domains\DataManagement\Database\Controllers;

use App\Domains\DataManagement\Database\Models\WebDatabase;
use App\Domains\DataManagement\Database\Models\WebDatabaseRecord;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RecordController extends Controller
{
    public function create($databaseId)
    {
        $database = WebDatabase::with('fields')->findOrFail($databaseId);
        return view('domains.database.record-create', compact('database'));
    }

    public function store(Request $request, $databaseId)
    {
        $database = WebDatabase::with('fields')->findOrFail($databaseId);

        $data = [];
        foreach ($database->fields as $field) {
            $value = $request->input("fields.{$field->name}");
            if ($field->type === 'boolean') {
                $value = $request->boolean("fields.{$field->name}");
            }
            $data[$field->name] = $value;
        }

        WebDatabaseRecord::create([
            'database_id' => $database->id,
            'data' => $data,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('databases.show', $database->id)
            ->with('success', 'レコードを追加しました。');
    }

    public function edit($databaseId, $recordId)
    {
        $database = WebDatabase::with('fields')->findOrFail($databaseId);
        $record = WebDatabaseRecord::where('database_id', $database->id)->findOrFail($recordId);
        return view('domains.database.record-edit', compact('database', 'record'));
    }

    public function update(Request $request, $databaseId, $recordId)
    {
        $database = WebDatabase::with('fields')->findOrFail($databaseId);
        $record = WebDatabaseRecord::where('database_id', $database->id)->findOrFail($recordId);

        $data = [];
        foreach ($database->fields as $field) {
            $value = $request->input("fields.{$field->name}");
            if ($field->type === 'boolean') {
                $value = $request->boolean("fields.{$field->name}");
            }
            $data[$field->name] = $value;
        }

        $record->update(['data' => $data]);

        return redirect()->route('databases.show', $database->id)
            ->with('success', 'レコードを更新しました。');
    }

    public function destroy($databaseId, $recordId)
    {
        $database = WebDatabase::findOrFail($databaseId);
        $record = WebDatabaseRecord::where('database_id', $database->id)->findOrFail($recordId);
        $record->delete();

        return redirect()->route('databases.show', $database->id)
            ->with('success', 'レコードを削除しました。');
    }
}
