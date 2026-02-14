<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">

    {{-- DASHBOARD --}}
    <li class="nav-item {{ request()->routeIs('kepsek.dashboard') ? 'active' : '' }}">
      <a class="nav-link" href="{{ route('kepsek.dashboard') }}">
        <i class="icon-grid menu-icon"></i>
        <span class="menu-title">Dashboard</span>
      </a>
    </li>

    {{-- LAPORAN --}}
    <li class="nav-item {{ request()->routeIs('kepsek.laporan') || request()->routeIs('kepsek.laporan.*') ? 'active' : '' }}">
      <a class="nav-link" href="{{ route('kepsek.laporan') }}">
        <i class="icon-bar-graph menu-icon"></i>
        <span class="menu-title">Laporan</span>
      </a>
    </li>

  </ul>
</nav>
