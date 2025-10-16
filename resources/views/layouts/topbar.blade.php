<header id="page-topbar">
    <div class="layout-width">
        <div class="navbar-header">
            <div class="d-flex">
                <!-- LOGO -->
                <div class="navbar-brand-box horizontal-logo">
                    <a href="{{ route('admin.dashboard') }}" class="logo logo-dark">
                        <span class="logo-sm">
                            <img src="{{ asset(admin_config('logo.small')) }}" alt="" height="22">
                        </span>
                        <span class="logo-lg">
                            <img src="{{ asset(admin_config('logo.dark')) }}" alt="" height="17">
                        </span>
                    </a>

                    <a href="{{ route('admin.dashboard') }}" class="logo logo-light">
                        <span class="logo-sm">
                            <img src="{{ asset(admin_config('logo.small')) }}" alt="" height="22">
                        </span>
                        <span class="logo-lg">
                            <img src="{{ asset(admin_config('logo.light')) }}" alt="" height="17">
                        </span>
                    </a>
                </div>

                <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger" id="topnav-hamburger-icon">
                    <span class="hamburger-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>
            </div>

            <div class="d-flex align-items-center">
                
                <!-- Language Selector -->
                @if(count(admin_languages()) > 1)
                <div class="dropdown ms-1 topbar-head-dropdown header-item">
                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="ri-global-line fs-22"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        @foreach(admin_languages() as $code => $lang)
                            <a href="{{ url()->current() }}?lang={{ $code }}" class="dropdown-item {{ app()->getLocale() === $code ? 'active' : '' }}">
                                <i class="fi fi-{{ $lang['flag'] }} me-2"></i>
                                <span class="align-middle">{{ $lang['name'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Full Screen -->
                <div class="ms-1 header-item d-none d-sm-flex">
                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle" data-toggle="fullscreen">
                        <i class='ri-fullscreen-line fs-22'></i>
                    </button>
                </div>

                <!-- User Dropdown -->
                <div class="dropdown ms-sm-3 header-item topbar-user">
                    <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="d-flex align-items-center">
                            <span class="text-start ms-xl-2">
                                <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">{{ auth()->user()->name ?? 'Usuario' }}</span>
                                <span class="d-none d-xl-block ms-1 fs-12 text-muted user-name-sub-text">{{ auth()->user()->email ?? '' }}</span>
                            </span>
                        </span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <!-- item-->
                        <h6 class="dropdown-header">Bienvenido!</h6>
                        <a class="dropdown-item" href="{{ route('profile.edit') ?? '#' }}">
                            <i class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i>
                            <span class="align-middle">Perfil</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ url('/') }}" target="_blank">
                            <i class="mdi mdi-eye text-muted fs-16 align-middle me-1"></i>
                            <span class="align-middle">Ver sitio web</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i>
                                <span class="align-middle">Cerrar sesión</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
