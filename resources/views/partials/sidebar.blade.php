<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ url('/') }}" class="brand-link">
        <img src="{{ asset('lte/assets/dist/img/AdminLTELogo.png') }}"
             class="brand-image img-circle elevation-3">
        <span class="brand-text font-weight-light">CC BLORA</span>
    </a>

    <div class="sidebar">
        {{-- User --}}
        {{-- <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('lte/assets/dist/img/user2-160x160.jpg') }}"
                     class="img-circle elevation-2">
            </div>
            <div class="info">
                <a href="#" class="d-block">Alexander Pierce</a>
            </div>
        </div> --}}

        {{-- Menu --}}
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">

                {{-- MENU APBD --}}
                <li class="nav-item has-treeview
                    {{ request()->routeIs('dashboard*','belanja.*') ? 'menu-open' : '' }}">

                    <a href="#" class="nav-link
                        {{ request()->routeIs('dashboard*','belanja.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-wallet"></i>
                        <p>
                            APBD
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">

                        {{-- DASHBOARD --}}
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}"
                            class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-chart-pie"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        {{-- DETAIL BELANJA --}}
                        <li class="nav-item">
                            <a href="{{ route('belanja.detail') }}"
                            class="nav-link {{ request()->routeIs('belanja.detail') ? 'active' : '' }}"
                            target="_blank">
                                <i class="nav-icon fas fa-table"></i>
                                <p>Detail Belanja</p>
                            </a>
                        </li>

                    </ul>
                </li>

            </ul>
        </nav>

    </div>
</aside>
