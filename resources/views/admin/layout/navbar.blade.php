<nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
  <!-- BRAND -->
  <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
    <a class="navbar-brand brand-logo mr-5" href="{{ url('/admin') }}">
      <img src="{{ asset('asset/images/logo.svg') }}" class="mr-2" alt="logo">
    </a>
    <a class="navbar-brand brand-logo-mini" href="{{ url('/admin') }}">
      <img src="{{ asset('assets/images/logo-mini.svg') }}" alt="logo">
    </a>
  </div>

  <!-- MENU -->
  <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">

    <!-- TOGGLE SIDEBAR -->
    <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
      <span class="icon-menu"></span>
    </button>

    <!-- RIGHT MENU -->
    <ul class="navbar-nav navbar-nav-right">

      <!-- PROFILE -->
      @auth
      <li class="nav-item nav-profile dropdown">
        <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
          <div class="profile-initial
            {{ auth()->user()->role === 'admin' ? 'admin' : 'kepsek' }}">
            {{ auth()->user()->role === 'admin' ? 'A' : 'K' }}
          </div>
        </a>

        <div class="dropdown-menu dropdown-menu-right navbar-dropdown shadow p-3"
             style="min-width:220px">

          <!-- USER NAME -->
          <div class="text-center mb-3">
            <i class="ti-user text-muted mr-1"></i>
            <strong>{{ auth()->user()->name }}</strong>
          </div>

          <!-- LOGOUT -->
          <div class="border rounded">
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit"
                class="dropdown-item d-flex align-items-center text-danger">
                <i class="bi bi-box-arrow-right mr-2"></i>
                Logout
              </button>
            </form>
          </div>

        </div>
      </li>
      @endauth

      <!-- GUEST -->
      @guest
      <li class="nav-item">
        <a class="nav-link" href="{{ route('login') }}">Login</a>
      </li>
      @endguest

    </ul>

    <!-- MOBILE TOGGLE -->
    <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center"
            type="button" data-toggle="offcanvas">
      <span class="icon-menu"></span>
    </button>

  </div>
</nav>
