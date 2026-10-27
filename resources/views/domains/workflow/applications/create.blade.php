@extends('layouts.app')

@section('title', '申請フォーム')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center mb-6">
        <a href="{{ route('workflow.templates.index') }}" class="text-gray-500 hover:text-gray-700 mr-3">←</a>
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ $template->name }}</h2>
            @if($template->description)
                <p class="text-sm text-gray-500 mt-1">{{ $template->description }}</p>
            @endif
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <form method="POST" action="{{ route('workflow.applications.store') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="template_id" value="{{ $template->id }}">

            <!-- 承認者選択 -->
            <div>
                <label for="approver_id" class="block text-sm font-medium text-gray-700">承認者 <span class="text-red-500">*</span></label>
                <select id="approver_id" name="approver_id" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">承認者を選択してください</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('approver_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
                @error('approver_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <hr class="border-gray-200">

            <!-- 動的フォームフィールド -->
            @foreach($template->fields as $field)
                <div>
                    <label for="field_{{ $field['name'] }}" class="block text-sm font-medium text-gray-700">
                        {{ $field['label'] }}
                        @if($field['required'])
                            <span class="text-red-500">*</span>
                        @endif
                    </label>

                    @if($field['type'] === 'text')
                        <input type="text" id="field_{{ $field['name'] }}"
                               name="form_data[{{ $field['name'] }}]"
                               value="{{ old('form_data.' . $field['name']) }}"
                               {{ $field['required'] ? 'required' : '' }}
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                    @elseif($field['type'] === 'textarea')
                        <textarea id="field_{{ $field['name'] }}"
                                  name="form_data[{{ $field['name'] }}]"
                                  rows="3"
                                  {{ $field['required'] ? 'required' : '' }}
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('form_data.' . $field['name']) }}</textarea>

                    @elseif($field['type'] === 'number')
                        <input type="number" id="field_{{ $field['name'] }}"
                               name="form_data[{{ $field['name'] }}]"
                               value="{{ old('form_data.' . $field['name']) }}"
                               {{ $field['required'] ? 'required' : '' }}
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                    @elseif($field['type'] === 'date')
                        <input type="date" id="field_{{ $field['name'] }}"
                               name="form_data[{{ $field['name'] }}]"
                               value="{{ old('form_data.' . $field['name']) }}"
                               {{ $field['required'] ? 'required' : '' }}
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                    @elseif($field['type'] === 'select')
                        <select id="field_{{ $field['name'] }}"
                                name="form_data[{{ $field['name'] }}]"
                                {{ $field['required'] ? 'required' : '' }}
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">選択してください</option>
                            @if(!empty($field['options']))
                                @foreach(explode(',', $field['options']) as $option)
                                    @php $opt = trim($option); @endphp
                                    <option value="{{ $opt }}" {{ old('form_data.' . $field['name']) === $opt ? 'selected' : '' }}>
                                        {{ $opt }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    @endif

                    @error('form_data.' . $field['name'])
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('workflow.templates.index') }}"
                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                    キャンセル
                </a>
                <button type="submit" name="action" value="draft"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                    下書き保存
                </button>
                <button type="submit" name="action" value="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                    申請を提出
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
