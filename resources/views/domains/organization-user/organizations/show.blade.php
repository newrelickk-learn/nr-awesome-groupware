@extends('layouts.app')

@section('title', $organization->name)

@section('content')
<div class="mb-6">
    <a href="{{ route('organizations.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">&larr; 組織一覧に戻る</a>
</div>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <!-- Organization details -->
    <div class="lg:col-span-1">
        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex justify-between items-start mb-4">
                <h2 class="text-lg font-semibold text-gray-800">{{ $organization->name }}</h2>
                <a href="{{ route('organizations.edit', $organization) }}"
                   class="bg-indigo-600 text-white px-3 py-1 rounded-md hover:bg-indigo-700 text-xs font-medium">
                    編集
                </a>
            </div>

            <dl class="space-y-3">
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase">親組織</dt>
                    <dd class="mt-1 text-sm text-gray-800">
                        @if($organization->parent)
                            <a href="{{ route('organizations.show', $organization->parent) }}" class="text-indigo-600 hover:text-indigo-800">
                                {{ $organization->parent->name }}
                            </a>
                        @else
                            なし
                        @endif
                    </dd>
                </div>

                @if($organization->description)
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase">説明</dt>
                    <dd class="mt-1 text-sm text-gray-800 whitespace-pre-wrap">{{ $organization->description }}</dd>
                </div>
                @endif

                @if($organization->children->count() > 0)
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase">子組織</dt>
                    <dd class="mt-1 space-y-1">
                        @foreach($organization->children as $child)
                            <a href="{{ route('organizations.show', $child) }}" class="block text-sm text-indigo-600 hover:text-indigo-800">
                                {{ $child->name }}
                            </a>
                        @endforeach
                    </dd>
                </div>
                @endif
            </dl>
        </div>
    </div>

    <!-- Members -->
    <div class="lg:col-span-2">
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-base font-semibold text-gray-700">所属ユーザー ({{ $organization->users->count() }}名)</h3>
            </div>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">名前</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">メール</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ロール</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($organization->users as $user)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('users.show', $user) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                {{ $user->name }}
                            </a>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $user->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $user->pivot->role }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-8 text-center text-sm text-gray-500">所属ユーザーがいません。</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
