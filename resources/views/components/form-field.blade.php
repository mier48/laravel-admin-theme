@props([
    'name',
    'label',
    'type' => 'text',
    'value' => '',
    'required' => false,
    'translatable' => false,
    'model' => null,
    'help' => null,
    'placeholder' => null,
    'options' => [],
    'rows' => 3,
])

@php
    $fieldId = str_replace(['[', ']', '.'], ['_', '', '_'], $name);
    $fieldValue = old($name, $value ?? ($model?->{$name} ?? ''));
@endphp

<div class="mb-3">
    @if($label)
        <label for="{{ $fieldId }}" class="form-label">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    @if($translatable)
        <x-admin-theme::language-tabs 
            :field="$name" 
            :type="$type" 
            :model="$model"
            :required="$required"
            :rows="$rows"
        />
    @else
        @switch($type)
            @case('textarea')
                <textarea 
                    name="{{ $name }}" 
                    id="{{ $fieldId }}"
                    class="form-control @error($name) is-invalid @enderror" 
                    rows="{{ $rows }}"
                    placeholder="{{ $placeholder }}"
                    {{ $required ? 'required' : '' }}>{{ $fieldValue }}</textarea>
                @break

            @case('wysiwyg')
                <textarea 
                    name="{{ $name }}" 
                    id="{{ $fieldId }}"
                    class="form-control ckeditor-classic @error($name) is-invalid @enderror" 
                    rows="{{ $rows }}"
                    {{ $required ? 'required' : '' }}>{{ $fieldValue }}</textarea>
                @break

            @case('select')
                <select 
                    name="{{ $name }}" 
                    id="{{ $fieldId }}"
                    class="form-select @error($name) is-invalid @enderror"
                    {{ $required ? 'required' : '' }}>
                    <option value="">Seleccionar...</option>
                    @foreach($options as $optionValue => $optionLabel)
                        <option value="{{ $optionValue }}" {{ $fieldValue == $optionValue ? 'selected' : '' }}>
                            {{ $optionLabel }}
                        </option>
                    @endforeach
                </select>
                @break

            @case('checkbox')
            @case('boolean')
                <div class="form-check form-switch">
                    <input 
                        type="checkbox" 
                        name="{{ $name }}" 
                        id="{{ $fieldId }}"
                        class="form-check-input @error($name) is-invalid @enderror" 
                        value="1"
                        {{ $fieldValue ? 'checked' : '' }}>
                    <label class="form-check-label" for="{{ $fieldId }}">
                        {{ $help }}
                    </label>
                </div>
                @break

            @case('file')
            @case('image')
                <input 
                    type="file" 
                    name="{{ $name }}" 
                    id="{{ $fieldId }}"
                    class="form-control @error($name) is-invalid @enderror"
                    accept="{{ $type === 'image' ? 'image/*' : '*' }}"
                    {{ $required ? 'required' : '' }}>
                
                @if($model && $model->{$name})
                    <div class="mt-2">
                        @if($type === 'image')
                            <img src="{{ Storage::url($model->{$name}) }}" 
                                 alt="{{ $label }}" 
                                 class="img-thumbnail" 
                                 style="max-height: 150px;">
                        @else
                            <a href="{{ Storage::url($model->{$name}) }}" target="_blank" class="btn btn-sm btn-secondary">
                                <i class="ri-file-line"></i> Ver archivo actual
                            </a>
                        @endif
                    </div>
                @endif
                @break

            @default
                <input 
                    type="{{ $type }}" 
                    name="{{ $name }}" 
                    id="{{ $fieldId }}"
                    class="form-control @error($name) is-invalid @enderror" 
                    value="{{ $fieldValue }}"
                    placeholder="{{ $placeholder }}"
                    {{ $required ? 'required' : '' }}>
        @endswitch

        @error($name)
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror

        @if($help && !in_array($type, ['checkbox', 'boolean']))
            <div class="form-text">{{ $help }}</div>
        @endif
    @endif
</div>
