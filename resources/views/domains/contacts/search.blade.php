@extends('layouts.app')

@section('title', '連絡先検索')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">連絡先検索</h2>
        <a href="{{ route('contacts.index') }}"
           class="text-sm text-indigo-600 hover:text-indigo-800">← アドレス帳に戻る</a>
    </div>

    {{-- 検索フォーム --}}
    <div class="bg-white shadow rounded-lg p-4">
        <form method="GET" action="{{ route('contacts.search') }}" class="flex items-end gap-3 flex-wrap">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">検索列</label>
                <select name="column"
                        class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <option value="last_name"  {{ $column === 'last_name'  ? 'selected' : '' }}>姓</option>
                    <option value="first_name" {{ $column === 'first_name' ? 'selected' : '' }}>名</option>
                    <option value="company"    {{ $column === 'company'    ? 'selected' : '' }}>会社名</option>
                    <option value="email"      {{ $column === 'email'      ? 'selected' : '' }}>メール</option>
                    <option value="department" {{ $column === 'department' ? 'selected' : '' }}>部署</option>
                </select>
            </div>
            <div class="flex-1 min-w-48">
                <label class="block text-xs font-medium text-gray-600 mb-1">キーワード</label>
                <input type="text" name="q" value="{{ $keyword }}"
                       placeholder="検索キーワードを入力..."
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            </div>
            <button type="submit"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                検索
            </button>
        </form>
    </div>

    {{-- 検索結果 --}}
    @if(!empty($contacts))
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-4 py-2 bg-gray-50 border-b text-sm text-gray-600">
                {{ count($contacts) }} 件の結果（最大200件表示）
            </div>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">名前</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">会社 / 部署</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">メール</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">電話</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($contacts as $contact)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <a href="{{ route('contacts.show', $contact->id) }}"
                                   class="text-indigo-600 hover:underline font-medium text-sm">
                                    {{ $contact->last_name }} {{ $contact->first_name }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ $contact->company }}
                                @if($contact->company)
                                    <span class="text-xs text-gray-400">（コンタクト {{ $contact->company_contact_count }}件）</span>
                                @endif
                                @if($contact->department)
                                    <span class="text-gray-400">/ {{ $contact->department }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $contact->email }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $contact->phone ?: $contact->mobile }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @elseif($keyword !== '')
        <div class="bg-white shadow rounded-lg p-8 text-center text-gray-500">
            「{{ $keyword }}」に一致する連絡先が見つかりませんでした。
        </div>
    @else
        <div class="bg-white shadow rounded-lg p-8 text-center text-gray-400 text-sm">
            キーワードを入力して検索してください。
        </div>
    @endif
</div>
@endsection
