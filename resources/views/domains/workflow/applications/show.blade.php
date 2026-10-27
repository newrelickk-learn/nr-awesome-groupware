@extends('layouts.app')

@section('title', '申請詳細')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('workflow.applications.index') }}" class="text-gray-500 hover:text-gray-700">←</a>
        <h2 class="text-2xl font-bold text-gray-800">申請詳細</h2>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md">
            {{ session('error') }}
        </div>
    @endif

    <!-- 申請情報 -->
    <div class="bg-white shadow rounded-lg p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-800">{{ $application->template->name }}</h3>
            @php
                $statusColor = match($application->status) {
                    'draft'    => 'bg-gray-100 text-gray-700',
                    'pending'  => 'bg-yellow-100 text-yellow-700',
                    'approved' => 'bg-green-100 text-green-700',
                    'rejected' => 'bg-red-100 text-red-700',
                    default    => 'bg-gray-100 text-gray-700',
                };
                $statusLabel = match($application->status) {
                    'draft'    => '下書き',
                    'pending'  => '承認待ち',
                    'approved' => '承認済み',
                    'rejected' => '却下',
                    default    => $application->status,
                };
            @endphp
            <span class="px-3 py-1 text-sm font-medium rounded-full {{ $statusColor }}">
                {{ $statusLabel }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <span class="text-gray-500">申請者</span>
                <p class="font-medium text-gray-800">{{ $application->applicant->name }}</p>
            </div>
            <div>
                <span class="text-gray-500">承認者</span>
                <p class="font-medium text-gray-800">{{ $application->approver ? $application->approver->name : '-' }}</p>
            </div>
            <div>
                <span class="text-gray-500">申請日時</span>
                <p class="font-medium text-gray-800">
                    {{ $application->submitted_at ? $application->submitted_at->format('Y/m/d H:i') : '-' }}
                </p>
            </div>
            <div>
                <span class="text-gray-500">更新日時</span>
                <p class="font-medium text-gray-800">{{ $application->updated_at->format('Y/m/d H:i') }}</p>
            </div>
        </div>

        @if($application->comment)
            <div class="bg-gray-50 rounded-md p-3">
                <p class="text-sm font-medium text-gray-700 mb-1">承認者コメント</p>
                <p class="text-sm text-gray-600">{{ $application->comment }}</p>
            </div>
        @endif
    </div>

    <!-- フォームデータ -->
    @if(!empty($application->form_data))
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">申請内容</h3>
            <dl class="space-y-3">
                @foreach($application->template->fields as $field)
                    <div class="grid grid-cols-3 gap-4">
                        <dt class="text-sm font-medium text-gray-500">{{ $field['label'] }}</dt>
                        <dd class="text-sm text-gray-800 col-span-2">
                            {{ $application->form_data[$field['name']] ?? '-' }}
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>
    @endif

    <!-- 承認/却下ボタン（承認者のみ表示、pending状態のみ） -->
    @if(auth()->id() === $application->approver_id && $application->status === 'pending')
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">承認・却下</h3>
            <div class="grid grid-cols-2 gap-4">
                <!-- 承認フォーム -->
                <form method="POST" action="{{ route('workflow.applications.approve', $application->id) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label for="approve_comment" class="block text-sm font-medium text-gray-700">コメント (任意)</label>
                        <textarea id="approve_comment" name="comment" rows="2"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                  placeholder="承認コメントを入力..."></textarea>
                    </div>
                    <button type="submit"
                            onclick="return confirm('この申請を承認しますか？')"
                            class="w-full bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-sm font-medium">
                        承認する
                    </button>
                </form>

                <!-- 却下フォーム -->
                <form method="POST" action="{{ route('workflow.applications.reject', $application->id) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label for="reject_comment" class="block text-sm font-medium text-gray-700">コメント (任意)</label>
                        <textarea id="reject_comment" name="comment" rows="2"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                  placeholder="却下理由を入力..."></textarea>
                    </div>
                    <button type="submit"
                            onclick="return confirm('この申請を却下しますか？')"
                            class="w-full bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 text-sm font-medium">
                        却下する
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
