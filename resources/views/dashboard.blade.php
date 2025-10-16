@extends('admin-theme::layouts.master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">{{ $title }}</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row">
    @forelse($stats as $key => $stat)
        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">{{ $stat['label'] }}</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                <span class="counter-value" data-target="{{ $stat['count'] }}">{{ $stat['count'] }}</span>
                            </h4>
                            <a href="{{ $stat['route'] }}" class="text-decoration-underline">Ver todos</a>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-primary-subtle rounded fs-3">
                                <i class="{{ $stat['icon'] }} text-primary"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="ri-dashboard-line display-4 text-muted"></i>
                    <h5 class="mt-3">Bienvenido al Panel de Administración</h5>
                    <p class="text-muted">Configura tus recursos en <code>config/admin-theme.php</code> para empezar.</p>
                </div>
            </div>
        </div>
    @endforelse
</div>

<!-- Welcome Card -->
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Información del Sistema</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-borderless mb-0">
                        <tbody>
                            <tr>
                                <th class="ps-0" scope="row">Laravel Version:</th>
                                <td class="text-muted">{{ app()->version() }}</td>
                            </tr>
                            <tr>
                                <th class="ps-0" scope="row">PHP Version:</th>
                                <td class="text-muted">{{ phpversion() }}</td>
                            </tr>
                            <tr>
                                <th class="ps-0" scope="row">Usuario actual:</th>
                                <td class="text-muted">{{ auth()->user()->name ?? 'N/A' }} ({{ auth()->user()->email ?? 'N/A' }})</td>
                            </tr>
                            <tr>
                                <th class="ps-0" scope="row">Idiomas configurados:</th>
                                <td class="text-muted">
                                    @foreach(admin_languages() as $code => $lang)
                                        <span class="badge bg-primary-subtle text-primary">
                                            <i class="fi fi-{{ $lang['flag'] }} me-1"></i>{{ $lang['name'] }}
                                        </span>
                                    @endforeach
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
