<div class="sidebar">

    <div class="logo text-center">

        <img src="{{ asset('assets/images/logo.png') }}"
             class="img-fluid"
             width="170">

    </div>

    <div class="menu mt-5">

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

            <i class="bi bi-grid-fill"></i>
            Dashboard

        </a>

        <!-- Riwayat -->
        <a href="{{ route('savings.history') }}"
           class="{{ request()->routeIs('savings.history') ? 'active' : '' }}">

            <i class="bi bi-clock-history"></i>
            Riwayat

        </a>

        <!-- Target -->
        <a href="{{ route('target') }}"
           class="{{ request()->routeIs('target') ? 'active' : '' }}">

            <i class="bi bi-bullseye"></i>
            Target

        </a>

        <!-- Profil -->
        <a href="{{ route('profile') }}"
           class="{{ request()->routeIs('profile') ? 'active' : '' }}">

            <i class="bi bi-person-fill"></i>
            Profil Anak

        </a>

    </div>

</div>