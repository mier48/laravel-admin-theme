<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <a href="{{ route('admin.dashboard') }}" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ asset(admin_config('logo.small')) }}" alt="Logo" height="26">
            </span>
            <span class="logo-lg">
                <img src="{{ asset(admin_config('logo.dark')) }}" alt="Logo" height="26">
            </span>
        </a>
        <a href="{{ route('admin.dashboard') }}" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ asset(admin_config('logo.small')) }}" alt="Logo" height="26">
            </span>
            <span class="logo-lg">
                <img src="{{ asset(admin_config('logo.light')) }}" alt="Logo" height="26">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">
            <ul class="navbar-nav" id="navbar-nav">
                
                @foreach(admin_menu_items() as $item)
                    @if($item['type'] === 'divider')
                        <li class="menu-title"><span>{{ $item['label'] }}</span></li>
                    
                    @elseif($item['type'] === 'link')
                        <li class="nav-item">
                            <a href="{{ route($item['route']) }}" 
                               class="nav-link menu-link {{ admin_active_route($item['active']) ? 'active' : '' }}">
                                <i class="{{ $item['icon'] }}"></i> 
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    
                    @elseif($item['type'] === 'dropdown')
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ admin_active_route($item['active'] ?? '') ? 'active' : '' }}" 
                               href="#{{ $item['id'] ?? Str::slug($item['label']) }}" 
                               data-bs-toggle="collapse" 
                               role="button" 
                               aria-expanded="{{ admin_active_route($item['active'] ?? '') ? 'true' : 'false' }}" 
                               aria-controls="{{ $item['id'] ?? Str::slug($item['label']) }}">
                                <i class="{{ $item['icon'] }}"></i> 
                                <span>{{ $item['label'] }}</span>
                            </a>
                            <div class="collapse menu-dropdown {{ admin_active_route($item['active'] ?? '') ? 'show' : '' }}" 
                                 id="{{ $item['id'] ?? Str::slug($item['label']) }}">
                                <ul class="nav nav-sm flex-column">
                                    @foreach($item['children'] ?? [] as $child)
                                        <li class="nav-item">
                                            <a href="{{ route($child['route']) }}" 
                                               class="nav-link {{ admin_active_route($child['active'] ?? '') ? 'active' : '' }}">
                                                {{ $child['label'] }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </li>
                    @endif
                @endforeach

            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
<!-- Vertical Overlay-->
<div class="vertical-overlay"></div>
