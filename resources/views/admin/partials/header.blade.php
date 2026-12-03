<header class="app-header">
    <nav class="navbar navbar-expand-lg navbar-light">
      <ul class="navbar-nav">
        <li class="nav-item d-block d-xl-none">
          <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
            <i class="ti ti-menu-2"></i>
          </a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="adminNotifDrop" data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi Layanan & Pengaduan">
            <i class="ti ti-bell-ringing"></i>
            @if(($adminPendingSuratCount ?? 0) > 0)
              <div class="notification bg-danger rounded-circle"></div>
            @endif
          </a>
          <div class="dropdown-menu dropdown-menu-start dropdown-menu-animate-up" aria-labelledby="adminNotifDrop" style="min-width: 280px;">
            <div class="message-body p-2">
              <div class="px-2 py-1 fw-bold small text-muted border-bottom mb-1">Notifikasi Layanan Warga</div>
              <a href="/admin/permohonan-surat" class="d-flex align-items-center justify-content-between gap-2 dropdown-item rounded">
                <span><i class="ti ti-file-text me-1 text-primary"></i>Permohonan Surat Menunggu</span>
                <span class="badge {{ ($adminPendingSuratCount ?? 0) > 0 ? 'bg-danger' : 'bg-secondary' }} rounded-pill">{{ $adminPendingSuratCount ?? 0 }}</span>
              </a>
              <a href="/admin/kontak" class="d-flex align-items-center justify-content-between gap-2 dropdown-item rounded">
                <span><i class="ti ti-mail-forward me-1 text-success"></i>Pengaduan Warga Masuk</span>
                <span class="badge bg-info rounded-pill">{{ $adminTotalPengaduanCount ?? 0 }}</span>
              </a>
            </div>
          </div>
        </li>
      </ul>
      <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
        <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
          <a href="/" target="_blank" class="btn btn-primary">Beranda Website</a>
          <li class="nav-item dropdown">
            <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
              aria-expanded="false">
              <img src="{{ ($foto && $foto->foto) ? asset('storage/' . $foto->foto) : '/assets/img/logo.png' }}" alt="Foto Admin" width="35" height="35" class="rounded-circle" style="object-fit: cover;">
            </a>
            <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
              <div class="message-body">
                <a href="/admin/profil" class="d-flex align-items-center gap-2 dropdown-item">
                  <i class="ti ti-user fs-6"></i>
                  <p class="mb-0 fs-3">Profil</p>
                </a>

                <a href="#" class="d-flex align-items-center gap-2 dropdown-item btn" onclick="event.preventDefault(); 
                        Swal.fire({
                            title: 'Konfirmasi Keluar',
                            text: 'Apakah Anda yakin ingin keluar?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Ya, Keluar!'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                document.getElementById('logout-form').submit();
                            }
                        });">
                    <i class="ti ti-logout fs-6"></i> {{ __('Keluar') }}
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>

              </div>
            </div>
          </li>
        </ul>
      </div>
    </nav>
  </header>
  <!--  Header End -->
