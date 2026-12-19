{{-- Renders a field schema as a form grid. Expects $fields and optional $item. --}}
<div class="row">
    @foreach ($fields as $field)
        @php
            $name = $field['name'];
            $type = $field['type'] ?? 'text';
            $value = old($name, $item->{$name} ?? ($field['default'] ?? ''));
            $col = $field['col'] ?? 12;
        @endphp
        <div class="field" style="grid-column: span {{ $col }} / span {{ $col }}">
            @if ($type === 'checkbox')
                <label style="display:flex;align-items:center;gap:8px;margin-bottom:0">
                    <input type="hidden" name="{{ $name }}" value="0">
                    <input type="checkbox" id="f-{{ $name }}" name="{{ $name }}" value="1" @checked((bool) $value) style="width:auto">
                    <span>{{ $field['label'] }}</span>
                </label>
            @else
                <label for="f-{{ $name }}">{{ $field['label'] }}@if (!empty($field['required'])) <span class="gold">*</span>@endif</label>

                @if ($type === 'textarea')
                    <textarea class="input" id="f-{{ $name }}" name="{{ $name }}" rows="{{ $field['rows'] ?? 4 }}"
                              @if (!empty($field['required'])) required @endif>{{ $value }}</textarea>
                @elseif ($type === 'select')
                    <select class="input" id="f-{{ $name }}" name="{{ $name }}" @if (!empty($field['required'])) required @endif>
                        @foreach (($field['options'] ?? []) as $optValue => $optLabel)
                            <option value="{{ $optValue }}" @selected((string) $value === (string) $optValue)>{{ $optLabel }}</option>
                        @endforeach
                    </select>
                @elseif ($type === 'number')
                    <input class="input" id="f-{{ $name }}" name="{{ $name }}" type="number" value="{{ $value }}"
                           min="{{ $field['min'] ?? 0 }}" max="{{ $field['max'] ?? 999999 }}"
                           @if (!empty($field['required'])) required @endif>
                @else
                    <input class="input" id="f-{{ $name }}" name="{{ $name }}" type="text" value="{{ $value }}"
                           maxlength="{{ $field['maxlength'] ?? 255 }}" @if (!empty($field['required'])) required @endif
                           @if (!empty($field['placeholder'])) placeholder="{{ $field['placeholder'] }}" @endif>
                @endif

                @if (!empty($field['hint']))
                    <div class="field__hint">{{ $field['hint'] }}</div>
                @endif
            @endif
        </div>
    @endforeach
</div>
