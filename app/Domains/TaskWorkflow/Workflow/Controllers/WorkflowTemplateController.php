<?php

namespace App\Domains\TaskWorkflow\Workflow\Controllers;

use App\Domains\TaskWorkflow\Workflow\Models\WorkflowTemplate;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkflowTemplateController extends Controller
{
    public function index()
    {
        $templates = WorkflowTemplate::with('creator')->latest()->get();
        return view('domains.workflow.templates.index', compact('templates'));
    }

    public function create()
    {
        return view('domains.workflow.templates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'fields'      => 'required|array|min:1',
            'fields.*.name'     => 'required|string|max:100',
            'fields.*.label'    => 'required|string|max:255',
            'fields.*.type'     => 'required|in:text,textarea,number,date,select',
            'fields.*.required' => 'nullable|boolean',
            'fields.*.options'  => 'nullable|string',
        ]);

        $fields = collect($validated['fields'])->map(function ($field) {
            return [
                'name'     => $field['name'],
                'label'    => $field['label'],
                'type'     => $field['type'],
                'required' => isset($field['required']) ? (bool) $field['required'] : false,
                'options'  => $field['options'] ?? null,
            ];
        })->values()->toArray();

        WorkflowTemplate::create([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'fields'      => $fields,
            'created_by'  => Auth::id(),
        ]);

        return redirect()->route('workflow.templates.index')
            ->with('success', 'テンプレートを作成しました。');
    }

    public function edit($id)
    {
        $template = WorkflowTemplate::findOrFail($id);
        return view('domains.workflow.templates.edit', compact('template'));
    }

    public function update(Request $request, $id)
    {
        $template = WorkflowTemplate::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'fields'      => 'required|array|min:1',
            'fields.*.name'     => 'required|string|max:100',
            'fields.*.label'    => 'required|string|max:255',
            'fields.*.type'     => 'required|in:text,textarea,number,date,select',
            'fields.*.required' => 'nullable|boolean',
            'fields.*.options'  => 'nullable|string',
        ]);

        $fields = collect($validated['fields'])->map(function ($field) {
            return [
                'name'     => $field['name'],
                'label'    => $field['label'],
                'type'     => $field['type'],
                'required' => isset($field['required']) ? (bool) $field['required'] : false,
                'options'  => $field['options'] ?? null,
            ];
        })->values()->toArray();

        $template->update([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'fields'      => $fields,
        ]);

        return redirect()->route('workflow.templates.index')
            ->with('success', 'テンプレートを更新しました。');
    }

    public function destroy($id)
    {
        $template = WorkflowTemplate::findOrFail($id);
        $template->delete();

        return redirect()->route('workflow.templates.index')
            ->with('success', 'テンプレートを削除しました。');
    }
}
