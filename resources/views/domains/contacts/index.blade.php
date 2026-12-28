@extends('layouts.app')

@section('title', 'アドレス帳')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">アドレス帳</h2>
        <div class="flex gap-2">
            <a href="{{ route('contacts.search') }}"
               class="bg-white border border-indigo-600 text-indigo-600 px-4 py-2 rounded-md hover:bg-indigo-50 text-sm font-medium">
                検索
            </a>
            <a href="{{ route('contacts.create') }}"
               class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                + 連絡先を追加
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    {{-- CSVインポート --}}
    <div class="bg-white shadow rounded-lg p-4">
        <h3 class="text-sm font-semibold text-gray-700 mb-2">CSVインポート</h3>
        <form action="{{ route('contacts.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-3">
            @csrf
            <input type="file" name="csv" accept=".csv,.txt"
                   class="block text-sm text-gray-500 file:mr-4 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            <button type="submit"
                    class="bg-gray-600 text-white px-3 py-1.5 rounded-md hover:bg-gray-700 text-sm font-medium">
                インポート
            </button>
        </form>
        <p class="text-xs text-gray-400 mt-1">CSV列: last_name, first_name, email, phone, company</p>
    </div>

    {{-- グループフィルタ --}}
    <div class="bg-white shadow rounded-lg p-4">
        <form method="GET" action="{{ route('contacts.index') }}" class="flex items-center gap-3">
            <label class="text-sm font-medium text-gray-700">グループ:</label>
            <select name="group_id"
                    class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                <option value="">すべて</option>
                @foreach($groups as $group)
                    <option value="{{ $group->id }}" {{ request('group_id') == $group->id ? 'selected' : '' }}>
                        {{ $group->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit"
                    class="bg-indigo-600 text-white px-3 py-1.5 rounded-md hover:bg-indigo-700 text-sm font-medium">
                絞り込み
            </button>
            @if(request('group_id'))
                <a href="{{ route('contacts.index') }}" class="text-sm text-gray-500 hover:text-gray-700">クリア</a>
            @endif
        </form>
    </div>

    {{-- 連絡先一覧 --}}
    @if($contacts->isEmpty())
        <div class="bg-white shadow rounded-lg p-8 text-center text-gray-500">
            連絡先がまだありません。
        </div>
    @else
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-4 py-2 bg-gray-50 border-b text-sm text-gray-600">
                全 {{ $contacts->total() }} 件中 {{ $contacts->firstItem() }}〜{{ $contacts->lastItem() }} 件表示
            </div>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">名前</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">会社 / 部署</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">メール</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">電話</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">グループ</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($contacts as $contact)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <a href="{{ route('contacts.show', $contact->id) }}"
                                   class="text-indigo-600 hover:underline font-medium text-sm">
                                    {{ $contact->full_name }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ $contact->company }}
                                @if($contact->department)
                                    <span class="text-gray-400">/ {{ $contact->department }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $contact->email }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $contact->phone ?: $contact->mobile }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">
                                {{ $contact->group?->name ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-right text-sm">
                                <a href="{{ route('contacts.edit', $contact->id) }}"
                                   class="text-indigo-500 hover:text-indigo-700 mr-3">編集</a>
                                <form method="POST" action="{{ route('contacts.destroy', $contact->id) }}"
                                      class="inline" onsubmit="return confirm('削除しますか？')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700">削除</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-4 py-3 border-t">
                {{ $contacts->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
