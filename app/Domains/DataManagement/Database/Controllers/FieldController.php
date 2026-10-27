<?php

namespace App\Domains\DataManagement\Database\Controllers;

use App\Domains\DataManagement\Database\Models\WebDatabase;
use App\Domains\DataManagement\Database\Models\WebDatabaseField;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FieldController extends Controller
{
    public function store(Request $request, $databaseId)
    {
        $request->validate([
            'name' => 'required|string|max:255|alpha_dash',
            'label' => 'required|string|max:255',
            'type' => 'required|in:text,number,date,select,boolean',
            'options' => 'nullable|string',
            'required' => 'nullable|boolean',
        ]);

        $database = WebDatabase::findOrFail($databaseId);

        $maxPosition = $database->fields()->max('position') ?? -1;

        $options = null;
        if ($request->type === 'select' && $request->options) {
            $options = array_filter(array_map('trim', explode("\n", $request->options)));
            $options = array_values($options);
        }

        WebDatabaseField::create([
            'database_id' => $database->id,
            'name' => $request->name,
            'label' => $request->label,
            'type' => $request->type,
            'options' => $options,
            'required' => $request->boolean('required'),
            'position' => $maxPosition + 1,
        ]);

        return redirect()->route('databases.show', $database->id)
            ->with('success', 'フィールドを追加しました。');
    }

    public function destroy($databaseId, $fieldId)
    {
        $database = WebDatabase::findOrFail($databaseId);
        $field = WebDatabaseField::where('database_id', $database->id)->findOrFail($fieldId);
        $field->delete();

        return redirect()->route('databases.show', $database->id)
            ->with('success', 'フィールドを削除しました。');
    }
}
