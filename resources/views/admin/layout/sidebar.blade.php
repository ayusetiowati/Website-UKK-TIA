<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">

    <li class="nav-item">
      <a class="nav-link" href="{{ route('admin.dashboard') }}">
        <i class="icon-grid menu-icon"></i>
        <span class="menu-title">Dashboard</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="{{ route('admin.pengguna') }}">
        <i class="icon-head menu-icon"></i>
        <span class="menu-title">Pengguna</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="{{ route('admin.siswa') }}">
        <i class="icon-columns menu-icon"></i>
        <span class="menu-title">Siswa</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="{{ route('admin.kategori') }}">
        <i class="icon-layers menu-icon"></i>
        <span class="menu-title">Kategori</span>
      </a>
    </li>

    {{-- ASPIRASI --}}
    <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#aspirasi">
        <i class="icon-layout menu-icon"></i>
        <span class="menu-title">Aspirasi</span>
        <i class="menu-arrow"></i>
      </a>

      <div class="collapse" id="aspirasi">
        <ul class="nav flex-column sub-menu">

          <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.aspirasi.list') }}">
              List Aspirasi
            </a>
          </li>

          {{-- MENU UMPAN BALIK --}}
          <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.aspirasi.umpanbalik.list') }}">
              Umpan Balik
          </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.aspirasi.histori') }}">
              Histori
            </a>
          </li>

        </ul>
      </div>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="{{ route('admin.laporan') }}">
        <i class="icon-bar-graph menu-icon"></i>
        <span class="menu-title">Laporan</span>
      </a>
    </li>

  </ul>
</nav>
