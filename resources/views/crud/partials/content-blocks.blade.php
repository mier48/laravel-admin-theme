<div class="content-blocks">
    <div class="alert alert-info">
        <i class="ri-information-line me-2"></i>
        {{ admin_trans('admin.content_blocks.help') }}
    </div>

    @php
        $languages = admin_languages();
        $defaultLang = admin_default_language();
        $groupedBlocks = collect($contentBlocks)->groupBy('section');
    @endphp

    @if($groupedBlocks->isEmpty())
        <div class="alert alert-warning">
            <i class="ri-alert-line me-2"></i>
            {{ admin_trans('admin.content_blocks.no_blocks') }}
        </div>
    @else
        @foreach($sections as $sectionKey => $sectionLabel)
            @php
                $sectionBlocks = $groupedBlocks->get($sectionKey, collect());
            @endphp

            @if($sectionBlocks->isNotEmpty())
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="ri-layout-masonry-line me-2"></i>
                        {{ $sectionLabel }}
                    </h5>
                </div>
                <div class="card-body">
                    @foreach($sectionBlocks as $block)
                    <div class="content-block-item mb-4 pb-4 border-bottom">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">
                                <span class="badge bg-primary me-2">{{ ucfirst($block->type) }}</span>
                                {{ $block->identifier }}
                            </h6>
                            <div class="form-check form-switch">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       name="content_block_{{ $block->id }}_active"
                                       id="block_active_{{ $block->id }}"
                                       value="1"
                                       {{ $block->active ? 'checked' : '' }}>
                                <label class="form-check-label" for="block_active_{{ $block->id }}">
                                    {{ admin_trans('admin.common.active') }}
                                </label>
                            </div>
                        </div>

                        <!-- Language Tabs -->
                        <ul class="nav nav-pills mb-3" role="tablist">
                            @foreach($languages as $code => $lang)
                            <li class="nav-item">
                                <a class="nav-link {{ $loop->first ? 'active' : '' }}" 
                                   data-bs-toggle="tab" 
                                   href="#block-{{ $block->id }}-{{ $code }}" 
                                   role="tab">
                                    <span class="flag-icon flag-icon-{{ $lang['flag'] }}"></span>
                                    {{ $lang['name'] }}
                                </a>
                            </li>
                            @endforeach
                        </ul>

                        <div class="tab-content">
                            @foreach($languages as $code => $lang)
                            @php
                                $suffix = $code === $defaultLang ? '' : '_' . $code;
                            @endphp
                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" 
                                 id="block-{{ $block->id }}-{{ $code }}" 
                                 role="tabpanel">
                                
                                @if(in_array($block->type, ['text', 'textarea', 'wysiwyg', 'html']))
                                    <!-- Title -->
                                    <div class="mb-3">
                                        <label for="block_{{ $block->id }}_title{{ $suffix }}" class="form-label">
                                            {{ admin_trans('admin.common.title') }}
                                        </label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="block_{{ $block->id }}_title{{ $suffix }}"
                                               name="content_block_{{ $block->id }}_title{{ $suffix }}"
                                               value="{{ old('content_block_' . $block->id . '_title' . $suffix, $block->{'title' . $suffix}) }}">
                                    </div>

                                    <!-- Content -->
                                    <div class="mb-3">
                                        <label for="block_{{ $block->id }}_content{{ $suffix }}" class="form-label">
                                            {{ admin_trans('admin.common.content') }}
                                        </label>
                                        
                                        @if($block->type === 'wysiwyg')
                                            <textarea class="form-control wysiwyg-editor" 
                                                      id="block_{{ $block->id }}_content{{ $suffix }}"
                                                      name="content_block_{{ $block->id }}_content{{ $suffix }}"
                                                      rows="6">{{ old('content_block_' . $block->id . '_content' . $suffix, $block->{'content' . $suffix}) }}</textarea>
                                        @elseif($block->type === 'textarea')
                                            <textarea class="form-control" 
                                                      id="block_{{ $block->id }}_content{{ $suffix }}"
                                                      name="content_block_{{ $block->id }}_content{{ $suffix }}"
                                                      rows="4">{{ old('content_block_' . $block->id . '_content' . $suffix, $block->{'content' . $suffix}) }}</textarea>
                                        @else
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="block_{{ $block->id }}_content{{ $suffix }}"
                                                   name="content_block_{{ $block->id }}_content{{ $suffix }}"
                                                   value="{{ old('content_block_' . $block->id . '_content' . $suffix, $block->{'content' . $suffix}) }}">
                                        @endif
                                    </div>
                                @endif

                                @if($block->type === 'image')
                                    <div class="mb-3">
                                        <label for="block_{{ $block->id }}_image{{ $suffix }}" class="form-label">
                                            {{ admin_trans('admin.common.image') }}
                                        </label>
                                        
                                        @if($block->image)
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/' . ($block->thumbnail ?? $block->image)) }}" 
                                                 alt="{{ $block->{'title' . $suffix} }}" 
                                                 class="img-thumbnail"
                                                 style="max-height: 150px;">
                                        </div>
                                        @endif

                                        <input type="file" 
                                               class="form-control" 
                                               id="block_{{ $block->id }}_image{{ $suffix }}"
                                               name="content_block_{{ $block->id }}_image"
                                               accept="image/*">
                                        <div class="form-text">
                                            {{ admin_trans('admin.common.max_file_size', ['size' => '5MB']) }}
                                        </div>
                                    </div>
                                @endif

                                @if($block->type === 'video')
                                    <div class="mb-3">
                                        <label for="block_{{ $block->id }}_content{{ $suffix }}" class="form-label">
                                            {{ admin_trans('admin.common.video_url') }}
                                        </label>
                                        <input type="url" 
                                               class="form-control" 
                                               id="block_{{ $block->id }}_content{{ $suffix }}"
                                               name="content_block_{{ $block->id }}_content{{ $suffix }}"
                                               value="{{ old('content_block_' . $block->id . '_content' . $suffix, $block->{'content' . $suffix}) }}"
                                               placeholder="https://youtube.com/watch?v=...">
                                        <div class="form-text">
                                            {{ admin_trans('admin.content_blocks.video_help') }}
                                        </div>
                                    </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        @endforeach
    @endif
</div>

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.0/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize CKEditor for WYSIWYG fields
    document.querySelectorAll('.wysiwyg-editor').forEach(element => {
        ClassicEditor
            .create(element, {
                toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|', 'undo', 'redo']
            })
            .catch(error => {
                console.error('CKEditor initialization error:', error);
            });
    });
});
</script>
@endpush
