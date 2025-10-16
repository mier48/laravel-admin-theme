@props(['field', 'type' => 'text', 'model' => null, 'required' => false, 'rows' => 3])

@php
    $languages = admin_languages();
    $defaultLanguage = admin_default_language();
    $fieldId = str_replace(['[', ']'], ['_', ''], $field);
@endphp

<div class="language-tabs-wrapper">
    <ul class="nav nav-tabs nav-tabs-custom mb-3" role="tablist">
        @foreach($languages as $code => $lang)
            <li class="nav-item">
                <a class="nav-link {{ $loop->first ? 'active' : '' }}" 
                   data-bs-toggle="tab" 
                   href="#{{ $fieldId }}_{{ $code }}" 
                   role="tab">
                    <i class="fi fi-{{ $lang['flag'] }} me-2"></i>
                    {{ $lang['name'] }}
                    @if($required && $code === $defaultLanguage)
                        <span class="text-danger">*</span>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>

    <div class="tab-content">
        @foreach($languages as $code => $lang)
            @php
                $fieldName = $code === $defaultLanguage ? $field : "{$field}_{$code}";
                $fieldValue = old($fieldName, $model?->{$fieldName} ?? '');
                $isRequired = $required && $code === $defaultLanguage;
            @endphp

            <div class="tab-pane {{ $loop->first ? 'active' : '' }}" 
                 id="{{ $fieldId }}_{{ $code }}" 
                 role="tabpanel">
                
                @if($type === 'textarea' || $type === 'wysiwyg')
                    <textarea 
                        name="{{ $fieldName }}" 
                        id="{{ $fieldId }}_{{ $code }}_input"
                        class="form-control @if($type === 'wysiwyg') ckeditor-classic @endif @error($fieldName) is-invalid @enderror" 
                        rows="{{ $rows }}"
                        {{ $isRequired ? 'required' : '' }}>{{ $fieldValue }}</textarea>
                @else
                    <input 
                        type="{{ $type }}" 
                        name="{{ $fieldName }}" 
                        id="{{ $fieldId }}_{{ $code }}_input"
                        class="form-control @error($fieldName) is-invalid @enderror" 
                        value="{{ $fieldValue }}"
                        {{ $isRequired ? 'required' : '' }}>
                @endif

                @error($fieldName)
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        @endforeach
    </div>
</div>
