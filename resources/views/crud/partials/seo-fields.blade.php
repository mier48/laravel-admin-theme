<div class="seo-fields">
    <div class="alert alert-info">
        <i class="ri-information-line me-2"></i>
        {{ admin_trans('admin.seo.help') }}
    </div>

    @php
        $languages = admin_languages();
        $defaultLang = admin_default_language();
    @endphp

    <!-- Language Tabs for SEO -->
    <ul class="nav nav-pills nav-justified mb-3" role="tablist">
        @foreach($languages as $code => $lang)
        <li class="nav-item">
            <a class="nav-link {{ $loop->first ? 'active' : '' }}" 
               data-bs-toggle="tab" 
               href="#seo-{{ $code }}" 
               role="tab">
                <span class="flag-icon flag-icon-{{ $lang['flag'] }}"></span>
                {{ $lang['name'] }}
            </a>
        </li>
        @endforeach
    </ul>

    <div class="tab-content">
        @foreach($languages as $code => $lang)
        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" 
             id="seo-{{ $code }}" 
             role="tabpanel">
            
            @php
                $suffix = $code === $defaultLang ? '' : '_' . $code;
            @endphp

            <!-- Meta Title -->
            <div class="mb-3">
                <label for="meta_title{{ $suffix }}" class="form-label">
                    {{ admin_trans('admin.seo.meta_title') }}
                    <span class="text-muted">({{ admin_trans('admin.seo.max_chars', ['max' => 60]) }})</span>
                </label>
                <input type="text" 
                       class="form-control" 
                       id="meta_title{{ $suffix }}" 
                       name="meta_title{{ $suffix }}" 
                       value="{{ old('meta_title' . $suffix, $item->{'meta_title' . $suffix} ?? '') }}"
                       maxlength="60">
                <div class="form-text">
                    <span class="char-count">0</span> / 60 {{ admin_trans('admin.common.characters') }}
                </div>
            </div>

            <!-- Meta Description -->
            <div class="mb-3">
                <label for="meta_description{{ $suffix }}" class="form-label">
                    {{ admin_trans('admin.seo.meta_description') }}
                    <span class="text-muted">({{ admin_trans('admin.seo.max_chars', ['max' => 160]) }})</span>
                </label>
                <textarea class="form-control" 
                          id="meta_description{{ $suffix }}" 
                          name="meta_description{{ $suffix }}" 
                          rows="3"
                          maxlength="160">{{ old('meta_description' . $suffix, $item->{'meta_description' . $suffix} ?? '') }}</textarea>
                <div class="form-text">
                    <span class="char-count">0</span> / 160 {{ admin_trans('admin.common.characters') }}
                </div>
            </div>

            <!-- Meta Keywords -->
            <div class="mb-3">
                <label for="meta_keywords{{ $suffix }}" class="form-label">
                    {{ admin_trans('admin.seo.meta_keywords') }}
                </label>
                <input type="text" 
                       class="form-control" 
                       id="meta_keywords{{ $suffix }}" 
                       name="meta_keywords{{ $suffix }}" 
                       value="{{ old('meta_keywords' . $suffix, $item->{'meta_keywords' . $suffix} ?? '') }}">
                <div class="form-text">
                    {{ admin_trans('admin.seo.keywords_help') }}
                </div>
            </div>

            @if(admin_config('seo.show_preview'))
            <!-- Google Preview -->
            <div class="card bg-light">
                <div class="card-body">
                    <h6 class="card-title">{{ admin_trans('admin.seo.google_preview') }}</h6>
                    <div class="google-preview">
                        <div class="google-preview-title text-primary">
                            {{ $item->{'meta_title' . $suffix} ?? $item->{'title' . $suffix} ?? 'Título de la página' }}
                        </div>
                        <div class="google-preview-url text-success small">
                            {{ config('app.url') }}/{{ $item->{'slug' . $suffix} ?? 'slug' }}
                        </div>
                        <div class="google-preview-description text-muted small">
                            {{ $item->{'meta_description' . $suffix} ?? 'Descripción de la página que aparecerá en los resultados de búsqueda.' }}
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
        @endforeach
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character counter for meta fields
    document.querySelectorAll('[maxlength]').forEach(field => {
        const updateCounter = () => {
            const counter = field.parentElement.querySelector('.char-count');
            if (counter) {
                counter.textContent = field.value.length;
            }
        };
        field.addEventListener('input', updateCounter);
        updateCounter();
    });

    // Update Google preview in real-time
    @if(admin_config('seo.show_preview'))
    document.querySelectorAll('[name^="meta_title"]').forEach(field => {
        field.addEventListener('input', function() {
            const lang = this.name.replace('meta_title', '').replace('_', '') || 'es';
            const preview = document.querySelector(`#seo-${lang} .google-preview-title`);
            if (preview) {
                preview.textContent = this.value || 'Título de la página';
            }
        });
    });

    document.querySelectorAll('[name^="meta_description"]').forEach(field => {
        field.addEventListener('input', function() {
            const lang = this.name.replace('meta_description', '').replace('_', '') || 'es';
            const preview = document.querySelector(`#seo-${lang} .google-preview-description`);
            if (preview) {
                preview.textContent = this.value || 'Descripción de la página.';
            }
        });
    });
    @endif
});
</script>
@endpush
