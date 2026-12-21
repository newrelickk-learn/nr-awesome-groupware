@extends('layouts.app')

@section('title', 'ワークフローテンプレート')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">ワークフローテンプレート</h2>
        <a href="{{ route('workflow.templates.create') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
            + テンプレートを作成
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    @if($templates->isEmpty())
        <div class="bg-white shadow rounded-lg p-8 text-center text-gray-500">
            テンプレートがまだありません。
        </div>
    @else
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">テンプレート名</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">説明</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">フィールド数</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">作成者</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">操作</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($templates as $template)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $template->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $template->description ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ count($template->fields) }} フィールド</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $template->creator->name }}</td>
                            <td class="px-6 py-4 text-sm font-medium">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('workflow.applications.create', $template->id) }}"
                                       class="text-indigo-600 hover:text-indigo-900">申請する</a>
                                    @if(auth()->id() === $template->created_by || auth()->user()->is_admin)
                                    <a href="{{ route('workflow.templates.edit', $template->id) }}"
                                       class="text-gray-600 hover:text-gray-900">編集</a>
                                    <form method="POST" action="{{ route('workflow.templates.destroy', $template->id) }}"
                                          onsubmit="return confirm('このテンプレートを削除しますか？')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700">削除</button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
