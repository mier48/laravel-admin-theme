@extends('admin-theme::layouts.master')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumbs -->
    @if(isset($breadcrumb) && count($breadcrumb) > 0)
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">{{ $title ?? 'Editar' }}</h4>
                <ol class="breadcrumb m-0">
                    @foreach($breadcrumb as $item)
                    <li class="breadcrumb-item{{ isset($item['url']) ? '' : ' active' }}">
                        @if(isset($item['url']))
                        <a href="{{ $item['url'] }}">{{ $item['title'] }}</a>
                        @else
                        {{ $item['title'] }}
                        @endif
                    </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <!-- Tab Navigation -->
                    <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#tab-general" role="tab">
                                <i class="ri-settings-4-line me-1"></i>
                                <span class="d-none d-md-inline">{{ admin_trans('admin.tabs.general') }}</span>
                            </a>
                        </li>
                        @if($showSeoTab ?? true)
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab-seo" role="tab">
                                <i class="ri-search-eye-line me-1"></i>
                                <span class="d-none d-md-inline">{{ admin_trans('admin.tabs.seo') }}</span>
                            </a>
                        </li>
                        @endif
                        @if($hasContentBlocks ?? false)
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab-content-blocks" role="tab">
                                <i class="ri-layout-grid-line me-1"></i>
                                <span class="d-none d-md-inline">{{ admin_trans('admin.tabs.content') }}</span>
                            </a>
                        </li>
                        @endif
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content p-3">
                        <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- General Tab -->
                            <div class="tab-pane fade show active" id="tab-general" role="tabpanel">
                                @include('admin-theme::crud.partials.general-fields', [
                                    'item' => $item,
                                    'fields' => $fields,
                                    'translatableFields' => $translatableFields ?? []
                                ])
                            </div>

                            <!-- SEO Tab -->
                            @if($showSeoTab ?? true)
                            <div class="tab-pane fade" id="tab-seo" role="tabpanel">
                                @include('admin-theme::crud.partials.seo-fields', [
                                    'item' => $item
                                ])
                            </div>
                            @endif

                            <!-- Content Blocks Tab -->
                            @if($hasContentBlocks ?? false)
                            <div class="tab-pane fade" id="tab-content-blocks" role="tabpanel">
                                @include('admin-theme::crud.partials.content-blocks', [
                                    'item' => $item,
                                    'contentBlocks' => $contentBlocks ?? [],
                                    'sections' => $contentBlockSections ?? []
                                ])
                            </div>
                            @endif

                            <!-- Form Actions -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="text-end">
                                        <a href="{{ $backUrl ?? url()->previous() }}" class="btn btn-secondary me-2">
                                            <i class="ri-arrow-left-line me-1"></i> {{ admin_trans('admin.actions.cancel') }}
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="ri-save-line me-1"></i> {{ admin_trans('admin.actions.save') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
