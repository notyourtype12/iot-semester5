<div class="main-sidebar sidebar-style-2">
  <aside id="sidebar-wrapper">

    <!-- Logo besar (saat sidebar normal) -->
  <div class="sidebar-brand normal-logo">
  <a href="{{ url('/dashboard') }}" class="d-flex align-items-center justify-content-center">
    <span style="font-weight: 900; font-size: 20px;">TOMATO</span>
  </a>
</div>


    <!-- Logo kecil (saat sidebar collapse / titik tiga ditekan) -->
    <div class="sidebar-brand sidebar-brand-sm collapsed-logo">
      <a href="{{ url('/admin/dashboard') }}">
        <img src="{{ asset('/storage/foto/logotomat.png') }}" alt="Logo Kecil" style="height:35px; margin-left:5px;">
      </a>
    </div>

    <ul class="sidebar-menu">
      <li><a href="{{ url('/admin/dashboard') }}" class="nav-link"><i class="fas fa-home"></i><span>Dashboard</span></a></li>
      <li><a class="nav-link" href="{{ url('/admin/history') }}"><i class="fas fa-history"></i><span>History</span></a></li>

      {{-- <li class="dropdown">
        <a href="#" class="nav-link has-dropdown" data-toggle="dropdown">
          <i class="fas fa-columns"></i> <span>Layout</span>
        </a>
        <ul class="dropdown-menu">
          <li><a class="nav-link" href="layout-default.html">Default Layout</a></li>
          <li><a class="nav-link" href="layout-transparent.html">Transparent Sidebar</a></li>
          <li><a class="nav-link" href="layout-top-navigation.html">Top Navigation</a></li>
        </ul>
      </li> --}}

      
    </ul>
  </aside>
</div>

<!-- Tambahkan CSS -->
<style>
  /* Default: tampilkan hanya logo besar */
  .collapsed-logo {
    display: none;
  }

  /* Saat sidebar collapse (class body.sidebar-mini aktif di Stisla) */
  body.sidebar-mini .normal-logo {
    display: none !important;
  }

  body.sidebar-mini .collapsed-logo {
    display: block !important;
  }
</style>
