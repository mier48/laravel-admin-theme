<div class="general-fields">
    @foreach($fields as $fieldName => $fieldConfig)
        @if(!in_array($fieldName, ['meta_title', 'meta_description', 'meta_keywords']))
            <div class="mb-3">
                @php
                    $isTranslatable = in_array($fieldName, $translatableFields);
                @endphp

                @if($isTranslatable)
                    <x-admin-theme::language-tabs 
                        :field="$fieldName" 
                        :type="$fieldConfig['type'] ?? 'text'"
                        :label="$fieldConfig['label'] ?? ucfirst($fieldName)"
                        :required="$fieldConfig['required'] ?? false"
                        :model="$item"
                        :options="$fieldConfig['options'] ?? []"
                    />
                @else
                    <x-admin-theme::form-field 
                        :name="$fieldName" 
                        :type="$fieldConfig['type'] ?? 'text'"
                        :label="$fieldConfig['label'] ?? ucfirst($fieldName)"
                        :required="$fieldConfig['required'] ?? false"
                        :model="$item"
                        :options="$fieldConfig['options'] ?? []"
                        :translatable="false"
                    />
                @endif
            </div>
        @endif
    @endforeach
</div>
