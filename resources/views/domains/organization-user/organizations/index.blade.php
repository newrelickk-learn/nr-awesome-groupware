@extends('layouts.app')

@section('title', '組織一覧')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-lg font-semibold text-gray-700">組織一覧</h2>
    <a href="{{ route('organizations.create') }}"
       class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
        新規作成
    </a>
</div>

<div class="bg-white shadow overflow-hidden rounded-lg">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">組織名</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">親組織</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">説明</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">操作</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($organizations as $organization)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap">
                    <a href="{{ route('organizations.show', $organization) }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                        {{ $organization->name }}
                    </a>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                    {{ $organization->parent?->name ?? '-' }}
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">
                    {{ Str::limit($organization->description, 60) ?? '-' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                    <a href="{{ route('organizations.edit', $organization) }}" class="text-indigo-600 hover:text-indigo-800 mr-3">編集</a>
                    <form action="{{ route('organizations.destroy', $organization) }}" method="POST" class="inline"
                          onsubmit="return confirm('削除しますか？')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800">削除</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">組織が登録されていません。</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
