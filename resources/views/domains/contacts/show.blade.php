@extends('layouts.app')

@section('title', $contact->full_name)

@section('content')
<div class="max-w-2xl">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-2xl font-bold text-gray-800">{{ $contact->full_name }}</h2>
        <a href="{{ route('contacts.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← 一覧へ戻る</a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-indigo-50 border-b border-indigo-100 flex items-center justify-between">
            <div>
                <h3 class="text-xl font-semibold text-indigo-800">{{ $contact->full_name }}</h3>
                @if($contact->group)
                    <span class="text-xs text-indigo-500">{{ $contact->group->name }}</span>
                @endif
            </div>
            <div class="flex gap-2">
                <a href="{{ route('contacts.edit', $contact->id) }}"
                   class="bg-white border border-gray-300 text-gray-700 px-3 py-1.5 rounded-md hover:bg-gray-50 text-sm font-medium">
                    編集
                </a>
                <form method="POST" action="{{ route('contacts.destroy', $contact->id) }}"
                      onsubmit="return confirm('削除しますか？')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="bg-red-600 text-white px-3 py-1.5 rounded-md hover:bg-red-700 text-sm font-medium">
                        削除
                    </button>
                </form>
            </div>
        </div>

        <div class="divide-y divide-gray-100">
            @if($contact->email)
                <div class="px-6 py-3 flex">
                    <span class="text-sm font-medium text-gray-500 w-32 flex-shrink-0">メール</span>
                    <a href="mailto:{{ $contact->email }}" class="text-sm text-indigo-600 hover:underline">{{ $contact->email }}</a>
                </div>
            @endif
            @if($contact->phone)
                <div class="px-6 py-3 flex">
                    <span class="text-sm font-medium text-gray-500 w-32 flex-shrink-0">電話</span>
                    <span class="text-sm text-gray-800">{{ $contact->phone }}</span>
                </div>
            @endif
            @if($contact->mobile)
                <div class="px-6 py-3 flex">
                    <span class="text-sm font-medium text-gray-500 w-32 flex-shrink-0">携帯</span>
                    <span class="text-sm text-gray-800">{{ $contact->mobile }}</span>
                </div>
            @endif
            @if($contact->company)
                <div class="px-6 py-3 flex">
                    <span class="text-sm font-medium text-gray-500 w-32 flex-shrink-0">会社</span>
                    <span class="text-sm text-gray-800">{{ $contact->company }}</span>
                </div>
            @endif
            @if($contact->department)
                <div class="px-6 py-3 flex">
                    <span class="text-sm font-medium text-gray-500 w-32 flex-shrink-0">部署</span>
                    <span class="text-sm text-gray-800">{{ $contact->department }}</span>
                </div>
            @endif
            @if($contact->address)
                <div class="px-6 py-3 flex">
                    <span class="text-sm font-medium text-gray-500 w-32 flex-shrink-0">住所</span>
                    <span class="text-sm text-gray-800 whitespace-pre-line">{{ $contact->address }}</span>
                </div>
            @endif
            @if($contact->notes)
                <div class="px-6 py-3 flex">
                    <span class="text-sm font-medium text-gray-500 w-32 flex-shrink-0">メモ</span>
                    <span class="text-sm text-gray-800 whitespace-pre-line">{{ $contact->notes }}</span>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
