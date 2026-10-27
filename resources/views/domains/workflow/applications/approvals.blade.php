@extends('layouts.app')

@section('title', '承認待ち一覧')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">承認待ち一覧</h2>
        <a href="{{ route('workflow.applications.index') }}"
           class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
            自分の申請一覧
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    @if($applications->isEmpty())
        <div class="bg-white shadow rounded-lg p-8 text-center text-gray-500">
            承認待ちの申請はありません。
        </div>
    @else
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">テンプレート</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">申請者</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">申請日時</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">操作</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($applications as $app)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $app->template->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $app->applicant->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $app->submitted_at ? $app->submitted_at->format('Y/m/d H:i') : '-' }}
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('workflow.applications.show', $app->id) }}"
                                   class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                    審査する
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
