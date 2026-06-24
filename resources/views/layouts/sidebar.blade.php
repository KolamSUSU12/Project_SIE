    <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <!-- Brand Logo -->
      @php
      $role = auth()->user()?->role ?? null;
      $brandRoute = match ($role) {
      'admin' => route('admin.dashboard'),
      'pimpinan' => route('pimpinan.laporan.index'),
      default => route('dashboard'),
      };
      @endphp
      <a href="{{ $brandRoute }}" class="brand-link">
        <img src="{{ asset('adminlte3/dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo"
          class="brand-image img-circle">
        <span class="brand-text font-weight-light">Keuangan</span>
      </a>

      <!-- Sidebar -->
      <div class="sidebar">
        @php
        $keuanganRoute = $brandRoute;
        @endphp
        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            @if(in_array($role, ['superadmin', 'owner', 'admin', 'pimpinan']))
            <li class="nav-item">
              <a wire:navigate href="{{ $keuanganRoute }}" class="nav-link @yield('menuKeuangan')">
                <i class="nav-icon fas fa-money-bill-wave"></i>
                <p>Keuangan</p>
              </a>
            </li>
            @endif

            @if(in_array($role, ['superadmin', 'owner']))
            <li class="nav-item">
              <a wire:navigate href="{{ route('superadmin.muatan.index') }}" class="nav-link @yield('menuSuperadminMuatan')">
                <i class="nav-icon fas fa-car-side text-danger"></i>
                <p>Kelola Trip</p>
              </a>
            </li>
            <li class="nav-item">
                <a wire:navigate href="{{ route('superadmin.trip.index') }}" class="nav-link @yield('menuSuperadminTrip')">
                  <i class="nav-icon fas fa-dollar-sign text-danger"></i>
                  <p>Gaji Supir</p>
                </a>
            </li>
            <li class="nav-item">
              <a wire:navigate href="{{ route('superadmin.supir.index') }}" class="nav-link @yield('menuSuperadminSupir')">
                <i class="nav-icon fas fa-id-card text-danger"></i>
                <p>Data Supir</p>
              </a>
            </li>

            <li class="nav-item">
              <a wire:navigate href="{{ route('superadmin.user.index') }}" class="nav-link @yield('menuSuperadminUser')">
                <i class="nav-icon fas fa-user text-danger"></i>
                <p>Data User</p>
              </a>
            </li>
            @endif

            @if(in_array($role, ['admin', 'owner']))
            <li class="nav-header">MENU ADMIN KEUANGAN</li>
            <li class="nav-item">
              <a wire:navigate href="{{ route('admin.invoice.index') }}" class="nav-link @yield('menuAdminInvoice')">
                <i class="nav-icon fas fa-newspaper text-warning"></i>
                <p>Invoice</p>
              </a>
            </li>
            <li class="nav-item">
              <a wire:navigate href="{{ route('admin.pembayaran.index') }}" class="nav-link @yield('menuAdminPembayaran')">
                <i class="nav-icon fas fa-coins text-success"></i>
                <p>Pembayaran</p>
              </a>
            </li>
            @endif

            @if(in_array($role, ['pimpinan', 'owner']))
            <li class="nav-header">MENU PIMPINAN</li>
            <li class="nav-item">
              <a wire:navigate href="{{ route('pimpinan.laporan.index') }}" class="nav-link @yield('menuPimpinanLaporan')">
                <i class="nav-icon fas fa-file text-danger"></i>
                <p>Laporan</p>
              </a>
            </li>
            @endif
          </ul>
        </nav>
      </div>
      <!-- /.sidebar -->
    </aside>