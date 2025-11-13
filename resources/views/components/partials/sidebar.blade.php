<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="#" class="brand-link text-center">
    <span class="brand-text font-weight-light">Poliklinik</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user (optional) -->
    @auth
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">{{ Auth::user()->nama }}</a>
          <small class="text-muted">{{ ucfirst(Auth::user()->role) }}</small>
        </div>
      </div>
    @endauth

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

        @auth
          @if (Auth::user()->role === 'admin')
            <!-- Dashboard Admin -->
            <li class="nav-item">
              <a href="{{ route('admin.dashboard') }}" class="nav-link">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>Dashboard Admin</p>
              </a>
            </li>

            <!-- Manajemen Poli -->
            <li class="nav-item">
              <a href="{{ route('polis.index') }}" class="nav-link">
                <i class="nav-icon fas fa-hospital"></i>
                <p>Manajemen Poli</p>
              </a>
            </li>

            <!-- Manajemen Dokter -->
            <li class="nav-item">
              <a href="{{ route('dokter.index') }}" class="nav-link">
                <i class="nav-icon fas fa-user-md"></i>
                <p>Manajemen Dokter</p>
              </a>
            </li>

          @elseif (Auth::user()->role === 'dokter')
            <li class="nav-item">
              <a href="{{ route('dokter.dashboard') }}" class="nav-link">
                <i class="nav-icon fas fa-stethoscope"></i>
                <p>Dashboard Dokter</p>
              </a>
            </li>
          @elseif (Auth::user()->role === 'pasien')
            <li class="nav-item">
              <a href="{{ route('pasien.dashboard') }}" class="nav-link">
                <i class="nav-icon fas fa-user"></i>
                <p>Dashboard Pasien</p>
              </a>
            </li>
          @endif
        @endauth

        <li class="nav-item mt-3">
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger w-100">
              <i class="fas fa-sign-out-alt mr-1"></i> Logout
            </button>
          </form>
        </li>
      </ul>
    </nav>
  </div>
</aside>
