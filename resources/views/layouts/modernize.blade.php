<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Koperasi Konsumen Cinde Barokah Sejahtera') - Koperasi Konsumen Cinde Barokah Sejahtera</title>
  <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logos/bmt-cinde-barokah.png') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}?v={{ filemtime(public_path('assets/css/styles.min.css')) }}">
  <link rel="stylesheet" href="{{ asset('assets/css/bmt-theme.css') }}?v={{ filemtime(public_path('assets/css/bmt-theme.css')) }}">
  <style>
    .confirm-delete-icon {
      width: 2.5rem;
      height: 2.5rem;
      border-radius: 999px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex: 0 0 auto;
      background: #fee2e2;
      color: #b91c1c;
      font-size: 1.25rem;
    }

    .confirm-delete-warning {
      display: flex;
      align-items: flex-start;
      gap: 0.5rem;
      padding: 0.75rem 0.875rem;
      border-radius: 0.5rem;
      background: #fff7ed;
      color: #9a3412;
      font-size: 0.8125rem;
    }

    .app-success-toast {
      border-radius: 0.75rem;
      overflow: hidden;
    }

    .app-success-toast .toast-body {
      font-weight: 500;
    }
  </style>
  @stack('styles')
</head>
<body>
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
    <aside class="left-sidebar">
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <div class="bmt-brand text-nowrap">
            <img src="{{ asset('assets/images/logos/bmt-cinde-barokah.png') }}" alt="Logo Koperasi Konsumen Cinde Barokah Sejahtera">
            <span class="bmt-brand-name"><strong>KOPERASI KONSUMEN</strong><small>Cinde Barokah Sejahtera</small></span>
          </div>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse"><i class="ti ti-x fs-8"></i></div>
        </div>
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            <li class="nav-small-cap"><i class="ti ti-dots nav-small-cap-icon fs-4"></i><span class="hide-menu">HOME</span></li>
            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <span><i class="ti ti-layout-dashboard"></i></span><span class="hide-menu">Dashboard</span>
              </a>
            </li>
            <li class="nav-small-cap"><i class="ti ti-dots nav-small-cap-icon fs-4"></i><span class="hide-menu">VIEW</span></li>
            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('penjualan.index', 'penjualan.master-data') ? 'active' : '' }}" href="{{ route('penjualan.index') }}">
                <span><i class="ti ti-shopping-cart"></i></span><span class="hide-menu">Penjualan</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('pembelian.index', 'pembelian.master-data') ? 'active' : '' }}" href="{{ route('pembelian.index') }}">
                <span><i class="ti ti-basket"></i></span><span class="hide-menu">Pembelian</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('laporan.laba-rugi') ? 'active' : '' }}" href="{{ route('laporan.laba-rugi') }}">
                <span><i class="ti ti-report-money"></i></span><span class="hide-menu">Laba Rugi</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('laporan.stok-akhir') ? 'active' : '' }}" href="{{ route('laporan.stok-akhir') }}">
                <span><i class="ti ti-packages"></i></span><span class="hide-menu">Stok Akhir</span>
              </a>
            </li>
            <li class="nav-small-cap"><i class="ti ti-dots nav-small-cap-icon fs-4"></i><span class="hide-menu">MASTER DATA</span></li>
            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('pemilik.*') ? 'active' : '' }}" href="{{ route('pemilik.index') }}">
                <span><i class="ti ti-id"></i></span><span class="hide-menu">Master ID Nama</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('penjualan.create.list') ? 'active' : '' }}" href="{{ route('penjualan.create.list') }}">
                <span><i class="ti ti-shopping-cart-plus"></i></span><span class="hide-menu">Create Penjualan</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('pembelian.create.list') ? 'active' : '' }}" href="{{ route('pembelian.create.list') }}">
                <span><i class="ti ti-receipt"></i></span><span class="hide-menu">Create Pembelian</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('impor.*') ? 'active' : '' }}" href="{{ route('impor.index') }}">
                <span><i class="ti ti-file-import"></i></span><span class="hide-menu">Impor</span>
              </a>
            </li>
            <li class="nav-small-cap"><i class="ti ti-dots nav-small-cap-icon fs-4"></i><span class="hide-menu">ACCOUNT</span></li>
            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('account.*') ? 'active' : '' }}" href="{{ route('account.edit') }}">
                <span><i class="ti ti-user"></i></span><span class="hide-menu">Edit Account</span>
              </a>
            </li>
            <li class="sidebar-item">
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="sidebar-link border-0 bg-transparent w-100 text-start" type="submit">
                  <span><i class="ti ti-logout"></i></span><span class="hide-menu">Logout</span>
                </button>
              </form>
            </li>
          </ul>
        </nav>
      </div>
    </aside>
    <div class="body-wrapper">
      <header class="app-header">
        <nav class="navbar navbar-expand-lg navbar-light">
          <ul class="navbar-nav">
            <li class="nav-item d-block d-xl-none">
              <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)"><i class="ti ti-menu-2"></i></a>
            </li>
          </ul>
          <div class="navbar-collapse justify-content-end px-0">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
              <li class="nav-item"><span class="nav-link">{{ auth()->user()->name }}</span></li>
            </ul>
          </div>
        </nav>
      </header>
      <div class="container-fluid app-content-with-footer">
        <div class="d-flex align-items-center justify-content-between mb-4">
          <h4 class="fw-semibold mb-0">@yield('page-title')</h4>
        </div>
        @if (session('success'))
          <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1090;">
            <div id="app-success-toast" class="toast app-success-toast text-bg-success border-0 shadow" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4500">
              <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2">
                  <i class="ti ti-circle-check fs-5" aria-hidden="true"></i>
                  <span>{{ session('success') }}</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
              </div>
            </div>
          </div>
        @endif
        @if ($errors->any())
          <div class="alert alert-danger" role="alert">
            <div class="fw-semibold mb-1">Periksa kembali data yang dimasukkan:</div>
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif
        @yield('content')
      </div>
    </div>
  </div>

  <div class="modal fade" id="confirm-delete-modal" tabindex="-1" aria-labelledby="confirm-delete-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow">
        <div class="modal-header border-0 pb-2">
          <div class="d-flex align-items-center gap-3">
            <span class="confirm-delete-icon" aria-hidden="true"><i class="ti ti-alert-triangle"></i></span>
            <div>
              <h6 class="modal-title mb-1" id="confirm-delete-title">Hapus data?</h6>
              <div class="text-muted fs-3">Tindakan ini permanen.</div>
            </div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body pt-2">
          <p class="mb-3" id="confirm-delete-message">Data akan dihapus permanen.</p>
          <div class="confirm-delete-warning">
            <i class="ti ti-info-circle fs-5" aria-hidden="true"></i>
            <span>Data yang sudah dihapus tidak bisa dikembalikan.</span>
          </div>
        </div>
        <div class="modal-footer border-0 pt-0">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-danger" id="confirm-delete-submit">
            <i class="ti ti-trash" aria-hidden="true"></i> Ya, Hapus
          </button>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/js/sidebarmenu.js') }}"></script>
  <script src="{{ asset('assets/js/app.min.js') }}"></script>
  <script>
    (() => {
      const successToastElement = document.getElementById('app-success-toast');
      if (successToastElement && window.bootstrap?.Toast) {
        new bootstrap.Toast(successToastElement, { delay: 4500 }).show();
      }

      const deleteModalElement = document.getElementById('confirm-delete-modal');
      if (!deleteModalElement || !window.bootstrap?.Modal) {
        return;
      }

      const deleteModal = new bootstrap.Modal(deleteModalElement);
      const deleteTitle = document.getElementById('confirm-delete-title');
      const deleteMessage = document.getElementById('confirm-delete-message');
      const deleteSubmit = document.getElementById('confirm-delete-submit');
      let pendingForm = null;

      document.querySelectorAll('form[data-confirm-delete]').forEach((form) => {
        form.addEventListener('submit', (event) => {
          event.preventDefault();
          pendingForm = form;
          deleteTitle.textContent = form.dataset.confirmTitle || 'Hapus data?';
          deleteMessage.textContent = form.dataset.confirmMessage || 'Data akan dihapus permanen.';
          deleteSubmit.disabled = false;
          deleteSubmit.innerHTML = '<i class="ti ti-trash" aria-hidden="true"></i> ' + (form.dataset.confirmButton || 'Ya, Hapus');
          deleteModal.show();
        });
      });

      deleteSubmit.addEventListener('click', () => {
        if (!pendingForm) {
          return;
        }

        const form = pendingForm;
        pendingForm = null;
        deleteSubmit.disabled = true;
        deleteSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Menghapus...';
        form.submit();
      });

      deleteModalElement.addEventListener('hidden.bs.modal', () => {
        pendingForm = null;
        deleteSubmit.disabled = false;
        deleteSubmit.innerHTML = '<i class="ti ti-trash" aria-hidden="true"></i> Ya, Hapus';
      });
    })();
  </script>
  @stack('scripts')
</body>
</html>
