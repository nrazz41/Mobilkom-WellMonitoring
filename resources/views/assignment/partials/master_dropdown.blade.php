{{-- resources/views/assignment/partials/master_dropdown.blade.php --}}

<div class="relative dropdown-container">
    <select name="details[{{ $index }}][{{ $type }}_input]"
        class="w-full border-gray-300 rounded-md text-xs p-1.5 focus:ring-indigo-500 shadow-sm {{ $type }}-select dynamic-dropdown custom-dropdown @if (isset($isResult) && $isResult) mb-1 @endif"
        data-index="{{ $index }}" data-type="{{ $type }}"
        onchange="toggleCustomInput(this, '{{ $type }}_custom_{{ $index }}')"
    >
        @php
            $title = match($type) {
                'action' => 'Action',
                'result' => 'Result',
                'remarks' => 'Remarks',
                'finding' => 'Finding',
                default => 'Pilihan',
            };
        @endphp
        <option value="">-- Pilih {{ $title }} --</option>
        @foreach ($list as $item)
            <option value="{{ $item['value'] }}" 
                data-custom="{{ $item['is_custom'] ? 'true' : 'false' }}"
                data-id="{{ $item['id'] ?? '' }}"
                @selected($selected == $item['value'])>
                {{ $item['value'] }}
                @if($item['is_custom'])
                    <span class="text-red-500 text-xs">(Manual)</span>
                @endif
            </option>
        @endforeach
        <option value="CUSTOM_INPUT" @if ($selected == 'CUSTOM_INPUT') selected @endif>
            -- INPUT LAINNYA --
        </option>
    </select>
</div>
<div id="{{ $type }}_custom_{{ $index }}" class="custom-input-container mt-1"
    style="display: {{ $selected == 'CUSTOM_INPUT' ? 'block' : 'none' }};">
    <div class="relative custom-input-container">
        @if (isset($isTextArea) && $isTextArea)
            <textarea name="details[{{ $index }}][{{ $type }}_custom]"
                class="w-full border-gray-300 rounded-md text-xs p-1.5 shadow-sm custom-text-input" rows="2"
                placeholder="{{ $placeholder }}" data-type="{{ $type }}">{{ $customValue }}</textarea>
        @else
            <input type="text" name="details[{{ $index }}][{{ $type }}_custom]"
                value="{{ $customValue }}"
                class="w-full border-gray-300 rounded-md text-xs p-1.5 shadow-sm custom-text-input"
                placeholder="{{ $placeholder }}" data-type="{{ $type }}">
        @endif
    </div>
</div>