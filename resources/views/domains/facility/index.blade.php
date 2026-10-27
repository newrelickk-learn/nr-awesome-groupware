@extends('layouts.app')

@section('title', '施設一覧')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">施設一覧</h2>
        @if(auth()->user()->is_admin)
            <a href="{{ route('facilities.create') }}"
               class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                + 施設を追加
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    @if($facilities->isEmpty())
        <div class="bg-white shadow rounded-lg p-8 text-center text-gray-500">
            施設がまだ登録されていません。
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($facilities as $facility)
                <div class="bg-white shadow rounded-lg overflow-hidden {{ !$facility->is_active ? 'opacity-60' : '' }}">
                    <div class="px-5 py-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">{{ $facility->name }}</h3>
                                @if($facility->location)
                                    <p class="text-sm text-gray-500 mt-0.5">{{ $facility->location }}</p>
                                @endif
                            </div>
                            @if(!$facility->is_active)
                                <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded">利用不可</span>
                            @endif
                        </div>
                        @if($facility->capacity)
                            <p class="text-sm text-gray-600 mt-2">定員: {{ $facility->capacity }}名</p>
                        @endif
                        @if($facility->description)
                            <p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ $facility->description }}</p>
                        @endif
                    </div>
                    <div class="px-5 pb-4 flex items-center gap-2">
                        <a href="{{ route('facilities.show', $facility->id) }}"
                           class="bg-indigo-600 text-white px-3 py-1.5 rounded-md hover:bg-indigo-700 text-sm font-medium">
                            カレンダーを見る
                        </a>
                        @if($facility->is_active)
                            <a href="{{ route('facilities.reservations.create', $facility->id) }}"
                               class="bg-white border border-indigo-300 text-indigo-600 px-3 py-1.5 rounded-md hover:bg-indigo-50 text-sm font-medium">
                                予約する
                            </a>
                        @endif
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('facilities.edit', $facility->id) }}"
                               class="text-sm text-gray-500 hover:text-gray-700 ml-auto">編集</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
