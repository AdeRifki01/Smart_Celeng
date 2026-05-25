<div class="sidebar shadow-lg">
    <div class="logo text-center d-flex justify-content-center align-items-center" style="height: 100px;">
        <img src="{{ asset('assets/images/logo.png') }}" class="img-fluid sidebar-logo-full" width="100">
        <img src="{{ asset('assets/images/logo.png') }}" class="img-fluid sidebar-logo-icon d-none" width="45">
    </div>

    <div class="menu mt-4">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-fill fs-5"></i>
            <span class="menu-text">Dashboard</span>
        </a>

        <!-- Riwayat -->
        <a href="{{ route('savings.history') }}" class="{{ request()->routeIs('savings.history') ? 'active' : '' }}">
            <i class="bi bi-clock-history fs-5"></i>
            <span class="menu-text">Riwayat</span>
        </a>

        <!-- Target -->
        <a href="{{ route('target') }}" class="{{ request()->routeIs('target') ? 'active' : '' }}">
            <i class="bi bi-bullseye fs-5"></i>
            <span class="menu-text">Target</span>
        </a>

        <!-- Profil -->
        <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'active' : '' }}">
            <i class="bi bi-person-fill fs-5"></i>
            <span class="menu-text">Profil Anak</span>
        </a>
    </div>
</div>