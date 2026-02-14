<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'SIMSAS-P Admin')</title>

  {{-- CSS --}}
  <link rel="stylesheet" href="{{ asset('asset/vendors/feather/feather.css') }}">
  <link rel="stylesheet" href="{{ asset('asset/vendors/ti-icons/css/themify-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('asset/vendors/css/vendor.bundle.base.css') }}">
  <link rel="stylesheet" href="{{ asset('asset/vendors/datatables.net-bs4/dataTables.bootstrap4.css') }}">
  <link rel="stylesheet" href="{{ asset('asset/css/vertical-layout-light/style.css') }}">

  <link rel="shortcut icon" href="{{ asset('asset/images/favicon.png') }}">
</head>

<body>
<div class="container-scroller">

  {{-- NAVBAR --}}
  @include('kepsek.layout.navbar')

  <div class="container-fluid page-body-wrapper">

    {{-- SIDEBAR --}}
    @include('kepsek.layout.sidebar')

    {{-- CONTENT --}}
    <div class="main-panel">
      <div class="content-wrapper">
        @yield('content')
      </div>

      {{-- FOOTER --}}
      @include('kepsek.layout.footer')

    </div>
  </div>
</div>

{{-- JS --}}
<script src="{{ asset('asset/vendors/js/vendor.bundle.base.js') }}"></script>
<script src="{{ asset('asset/vendors/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('asset/vendors/datatables.net/jquery.dataTables.js') }}"></script>
<script src="{{ asset('asset/vendors/datatables.net-bs4/dataTables.bootstrap4.js') }}"></script>

<script src="{{ asset('asset/js/off-canvas.js') }}"></script>
<script src="{{ asset('asset/js/hoverable-collapse.js') }}"></script>
<script src="{{ asset('asset/js/hoverable-collapse.js') }}"></script>
<script src="{{ asset('asset/js/template.js') }}"></script>
<script src="{{ asset('asset/js/settings.js') }}"></script>
<script src="{{ asset('asset/js/todolist.js') }}"></script>
<script src="{{ asset('asset/js/dashboard.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
