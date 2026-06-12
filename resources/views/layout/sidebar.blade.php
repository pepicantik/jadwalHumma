
<div id="miniSidebar">
  <div class="brand-logo">
    <a class="d-none d-md-flex align-items-center gap-2" href="{{ route('admin.dashboard') }}">
      <img src="{{ asset('assets/images/brand/logo/logo-icon.svg') }}" alt="" />
      <span class="fw-bold fs-4 site-logo-text" style="color: #2C5EAD;">JadwalDigital</span>
    </a>
  </div>
  
  <ul class="navbar-nav flex-column">

    <!-- DASHBOARD -->
    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <a class="nav-link" href="{{ route('admin.dashboard') }}">
        <span class="nav-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-speedometer">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M12 7v5l3 3" />
            <path d="M12 21a9 9 0 1 0 -9 -9" />
            <path d="M5 12a7 7 0 1 0 7 -7" />
          </svg>
        </span> 
        <span class="text">Dashboard</span>
      </a>
    </li>

    <!-- HEADER MENU DATA MASTER -->
    <li class="nav-item">
      <div class="nav-heading">Data Master</div>
      <hr class="mx-5 nav-line mb-1" />
    </li>

    <!-- MENU GURU -->
    <li class="nav-item {{ request()->routeIs('guru.*') ? 'active' : '' }}">
      <a class="nav-link" href="{{ route('guru.index') }}">
        <span class="nav-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-users">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
            <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
            <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
          </svg>
        </span>
        <span class="text">Data Guru</span>
      </a>
    </li>

    <!-- MENU MATA PELAJARAN -->
    <li class="nav-item {{ request()->routeIs('mapel.*') ? 'active' : '' }}">
      <a class="nav-link" href="{{ route('mapel.index') }}">
        <span class="nav-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-book">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0" />
            <path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0" />
            <path d="M3 6l0 13" />
            <path d="M12 6l0 13" />
            <path d="M21 6l0 13" />
          </svg>
        </span>
        <span class="text">Mata Pelajaran</span>
      </a>
    </li>

    <!-- MENU KELAS -->
    <li class="nav-item {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
      <a class="nav-link" href="{{ route('kelas.index') }}">
        <span class="nav-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-building-community">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M8 9l5 5v7h-5v-4m0 4h-5v-7l5 -5m1 1v-6a1 1 0 0 1 1 -1h10a1 1 0 0 1 1 1v17h-8" />
            <path d="M13 7l0 .01" />
            <path d="M17 7l0 .01" />
            <path d="M17 11l0 .01" />
            <path d="M17 15l0 .01" />
          </svg>
        </span>
        <span class="text">Kelas</span>
      </a>
    </li>

    <!-- MENU RUANGAN -->
    <li class="nav-item {{ request()->routeIs('ruangan.*') ? 'active' : '' }}">
      <a class="nav-link" href="{{ route('ruangan.index') }}">
        <span class="nav-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-door">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M14 12v.01" />
            <path d="M3 21h18" />
            <path d="M6 21v-16a2 2 0 0 1 2 -2h8a2 2 0 0 1 2 2v16" />
          </svg>
        </span>
        <span class="text">Ruangan</span>
      </a>
    </li>

    <!-- HEADER MENU JADWAL -->
    <li class="nav-item">
      <div class="nav-heading">Akademik</div>
      <hr class="mx-5 nav-line mb-1" />
    </li>

    <!-- MENU JADWAL PELAJARAN -->
    <li class="nav-item {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
      <a class="nav-link" href="{{ route('jadwal.index') }}">
        <span class="nav-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-week">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" />
            <path d="M16 3v4" />
            <path d="M8 3v4" />
            <path d="M4 11h16" />
            <path d="M8 15h.01" />
            <path d="M11.5 15h.01" />
            <path d="M15 15h.01" />
          </svg>
        </span>
        <span class="text">Jadwal Pelajaran</span>
      </a>
    </li>

    <!-- FOOTER WITH LOGOUT -->
    <li class="nav-item mt-auto pt-4">
      <hr class="mx-5" />
    </li>
    
    <li class="nav-item">
      <form method="POST" action="{{ route('logout') }}" id="logout-form">
        @csrf
        <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
        style="background:transparent; color:#2C5EAD; border:1.5px solid #2C5EAD; border-radius:6px; padding:5px 12px;"
        onmouseover="this.style.background='#2C5EAD'; this.style.color='#fff';"
        onmouseout="this.style.background='transparent'; this.style.color='#2C5EAD';">
          <span class="nav-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-logout">
              <path stroke="none" d="M0 0h24v24H0z" fill="none" />
              <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" />
              <path d="M9 12h12l-3 -3" />
              <path d="M18 15l3 -3" />
            </svg>
          </span>
          <span class="text">Logout</span>
        </a>
      </form>
    </li>

  </ul>
</div>

<!-- Offcanvas untuk mobile -->
<div class="offcanvasNav offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
  <div class="offcanvas-header">
    <a class="d-flex align-items-center gap-2" href="{{ route('admin.dashboard') }}">
      <span class="fw-bold fs-4 site-logo-text" style="color: #2C5EAD;">JadwalDigital</span>
    </a>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body p-0">
    <ul class="navbar-nav flex-column">

    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('guru.index') }}">Data Guru</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('mapel.index') }}">Mata Pelajaran</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('kelas.index') }}">Kelas</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('ruangan.index') }}">Ruangan</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('jadwal.index') }}">Jadwal Pelajaran</a>
      </li>
      <li class="nav-item">
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="nav-link btn btn-link text-start w-100">Logout</button>
        </form>
      </li>
    </ul>
  </div>
</div>

<style>
  #miniSidebar .nav-link:hover {
    background-color: rgba(44, 94, 173, 0.1) !important;
    color: #2C5EAD !important;
    border-radius: 8px;
  }

  .offcanvasNav .nav-link:hover {
    background-color: rgba(44, 94, 173, 0.1) !important;
    color: #2C5EAD !important;
    border-radius: 8px;
  }
</style>