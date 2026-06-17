<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SCM Apotek</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Icon -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- OVERLAY -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- SIDEBAR -->
<div class="sidebar p-3" id="sidebar">

    <!-- LOGO -->
    <div class="d-flex align-items-center mb-4 pb-2 border-bottom">
        <img src="{{ asset('img/logo-wide.png') }}" alt="Apotek Templek Sehat" style="max-width: 100%; height: auto; max-height: 55px; object-fit: contain;">
    </div>

    <!-- MENU -->
    <small class="text-muted d-block mb-2 mt-2 px-2">BERANDA</small>
    <a href="{{ auth()->user()->role === 'admin' ? '/admin/dashboard' : '/manajer/dashboard' }}" class="d-block py-2 px-3 mb-1 text-decoration-none {{ request()->is('/', 'admin/dashboard', 'manajer/dashboard') ? 'active-parent' : 'rounded' }}">
        <i class="bi bi-house me-2"></i> Beranda
    </a>

    <small class="text-muted mt-4 d-block mb-2 px-2">MASTER</small>

    <!-- DROPDOWN STOCK -->
    <a href="#" class="d-block py-2 px-3 mb-1 submenu-toggle text-decoration-none {{ request()->is('obat*', 'kategori*', 'jenis*', 'satuan*') ? 'active-parent' : 'rounded' }}" data-target="#stockMenu">
        <i class="bi bi-box me-2"></i> Stock Barang
        <i class="bi bi-chevron-down float-end mt-1 {{ request()->is('obat*', 'kategori*', 'jenis*', 'satuan*') ? 'rotate-180' : '' }}" style="font-size: 12px; transition: transform 0.3s;"></i>
    </a>

    <div class="mb-2" id="stockMenu" style="{{ request()->is('obat*', 'kategori*', 'jenis*', 'satuan*') ? '' : 'display: none;' }}">
        <a href="/obat" class="d-block py-2 pe-3 mb-1 text-decoration-none submenu-item {{ request()->is('obat*') ? 'menu-active' : '' }}">Data Barang</a>
        <a href="/kategori" class="d-block py-2 pe-3 mb-1 text-decoration-none submenu-item {{ request()->is('kategori*') ? 'menu-active' : '' }}">Kategori Barang</a>
        <a href="/jenis" class="d-block py-2 pe-3 mb-1 text-decoration-none submenu-item {{ request()->is('jenis*') ? 'menu-active' : '' }}">Jenis Barang</a>
        <a href="/satuan" class="d-block py-2 pe-3 mb-1 text-decoration-none submenu-item {{ request()->is('satuan*') ? 'menu-active' : '' }}">Satuan Barang</a>
    </div>

    <a href="/supplier" class="d-block py-2 px-3 mb-1 text-decoration-none {{ request()->is('supplier*') ? 'active-parent' : 'rounded' }}">
        <i class="bi bi-truck me-2"></i> Data Supplier
    </a>

    <small class="text-muted mt-4 d-block mb-2 px-2">TRANSAKSI</small>

    <a href="/transaksi/masuk" class="d-block py-2 px-3 mb-1 text-decoration-none {{ request()->is('transaksi/masuk*') ? 'active-parent' : 'rounded' }}">
        <i class="bi bi-box-arrow-in-down me-2"></i> Barang Masuk
    </a>

    <a href="/transaksi/keluar" class="d-block py-2 px-3 mb-1 text-decoration-none {{ request()->is('transaksi/keluar*') ? 'active-parent' : 'rounded' }}">
        <i class="bi bi-box-arrow-up me-2"></i> Barang Keluar
    </a>

    <a href="/transaksi/retur" class="d-block py-2 px-3 mb-1 text-decoration-none {{ request()->is('transaksi/retur*') ? 'active-parent' : 'rounded' }}">
        <i class="bi bi-arrow-return-left me-2"></i> Barang Retur
    </a>

    <a href="/transaksi/kadaluarsa" class="d-block py-2 px-3 mb-1 text-decoration-none {{ request()->is('transaksi/kadaluarsa*') ? 'active-parent' : 'rounded' }}">
        <i class="bi bi-calendar-x me-2"></i> Barang Kadaluarsa
    </a>

    <small class="text-muted mt-4 d-block mb-2 px-2">LAPORAN</small>

    <!-- DROPDOWN LAPORAN BARANG -->
    <a href="#" class="d-block py-2 px-3 mb-1 submenu-toggle text-decoration-none {{ request()->is('laporan*') ? 'active-parent' : 'rounded' }}" data-target="#laporanBarang">
        <i class="bi bi-file-earmark-text me-2"></i> Laporan Barang
        <i class="bi bi-chevron-down float-end mt-1 {{ request()->is('laporan*') ? 'rotate-180' : '' }}" style="font-size: 12px; transition: transform 0.3s;"></i>
    </a>

    <div class="mb-2" id="laporanBarang" style="{{ request()->is('laporan*') ? '' : 'display: none;' }}">
        <a href="/laporan/masuk" class="d-block py-2 pe-3 mb-1 text-decoration-none submenu-item {{ request()->is('laporan/masuk*') ? 'menu-active' : '' }}">Laporan Masuk</a>
        <a href="/laporan/keluar" class="d-block py-2 pe-3 mb-1 text-decoration-none submenu-item {{ request()->is('laporan/keluar*') ? 'menu-active' : '' }}">Laporan Keluar</a>
        <a href="/laporan/penjualan" class="d-block py-2 pe-3 mb-1 text-decoration-none submenu-item {{ request()->is('laporan/penjualan*') ? 'menu-active' : '' }}">Laporan Penjualan</a>
    </div>

</div>

<!-- MAIN -->
<div class="main">

<!-- TOPBAR -->
<div class="topbar d-flex justify-content-between align-items-center">

    <!-- KIRI -->
    <div class="d-flex align-items-center flex-grow-1">
        <button class="btn btn-light d-lg-none me-2" id="sidebarToggle">
            <i class="bi bi-list fs-4"></i>
        </button>
        <div class="date-text text-truncate d-flex align-items-center" style="color: #475569;">
            <i class="bi bi-calendar3 me-2 text-primary fs-5"></i>
            <strong>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</strong>
        </div>
    </div>

    <!-- KANAN -->
    <div class="d-flex align-items-center gap-3 ms-auto" style="min-height: 40px; justify-content: flex-end !important;">

        <!-- NOTIF -->
        @php
            $globalExpiredCount = 0;
            $globalNearExpiredCount = 0;
            $globalLowStockCount = 0;
            $globalNow = \Carbon\Carbon::now();
            $globalAlerts = [];

            // Ambil data obat untuk cek stok dan kadaluarsa
            $globalObat = \App\Models\Obat::all();

            foreach($globalObat as $o) {
                // Cek Stok Menipis
                if ($o->stok <= 15) {
                    $globalLowStockCount++;
                    $globalAlerts[] = [
                        'type' => 'low_stock',
                        'message' => 'Stok ' . $o->nama . ' menipis (Sisa ' . $o->stok . ')'
                    ];
                }

                // Cek Kadaluarsa
                if ($o->tgl_kadaluarsa && $o->stok > 0) {
                    $kd = \Carbon\Carbon::parse($o->tgl_kadaluarsa)->startOfDay();
                    $today = \Carbon\Carbon::now()->startOfDay();
                    $diff = $today->diffInDays($kd, false);

                    if ($diff <= 0) {
                        $globalExpiredCount++;
                        $globalAlerts[] = [
                            'type' => 'expired',
                            'message' => $o->nama . ' kadaluarsa (' . $kd->format('d/m/Y') . ')'
                        ];
                    } elseif ($diff <= 90 && $diff > 0) {
                        $globalNearExpiredCount++;
                        $globalAlerts[] = [
                            'type' => 'near_expired',
                            'message' => $o->nama . ' kadaluarsa dalam ' . $diff . ' hari'
                        ];
                    }
                }
            }
            $totalAlerts = count($globalAlerts);
        @endphp

        <div class="dropdown">
            <div class="position-relative d-flex align-items-center justify-content-center" data-bs-toggle="dropdown" style="cursor: pointer; width: 40px; height: 40px; border-radius: 50%; transition: all 0.2s;">
                <i class="bi bi-bell fs-5 text-secondary"></i>
                @if($totalAlerts > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 9px; padding: 3px 6px; z-index: 5;">
                        {{ $totalAlerts }}
                    </span>
                @endif
            </div>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width: 320px; border-radius: 16px; max-height: 400px; overflow-y: auto; z-index: 10000; margin-top: 10px;">
                <li class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center bg-light" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                    <strong class="text-dark" style="font-size: 14px;">Notifikasi Sistem</strong>
                    <span class="badge bg-primary rounded-pill">{{ $totalAlerts }}</span>
                </li>
                @forelse(array_slice($globalAlerts, 0, 8) as $alert)
                    <li>
                        <a href="{{ $alert['type'] == 'low_stock' ? '/obat' : '/transaksi/kadaluarsa' }}" class="dropdown-item d-flex align-items-center py-2 px-3 border-bottom text-wrap" style="gap: 12px; transition: all 0.2s; cursor: pointer;">
                            <div class="d-flex justify-content-center align-items-center rounded-circle shadow-sm" style="width: 38px; height: 38px; flex-shrink: 0; background-color: {{ $alert['type'] == 'expired' ? '#fee2e2' : ($alert['type'] == 'near' ? '#fef3c7' : '#e0f2fe') }};">
                                @if($alert['type'] == 'expired')
                                    <i class="bi bi-exclamation-octagon-fill text-danger fs-5"></i>
                                @elseif($alert['type'] == 'near')
                                    <i class="bi bi-exclamation-triangle-fill text-warning fs-5" style="color: #d97706 !important;"></i>
                                @elseif($alert['type'] == 'low_stock')
                                    <i class="bi bi-box-seam-fill text-primary fs-5"></i>
                                @endif
                            </div>
                            <div class="d-flex flex-column">
                                <span class="text-dark fw-bold mb-1" style="font-size: 13px; line-height: 1.2;">
                                    {{ $alert['type'] == 'expired' ? 'Kadaluarsa' : ($alert['type'] == 'near' ? 'Mendekati Expired' : 'Stok Menipis') }}
                                </span>
                                <span class="text-secondary" style="font-size: 12px; line-height: 1.3;">{{ $alert['message'] }}</span>
                            </div>
                        </a>
                    </li>
                @empty
                    <li class="px-3 py-4 text-center text-muted" style="font-size: 13px;">
                        <i class="bi bi-check-circle-fill text-success fs-3 d-block mb-2"></i>
                        Semua stok & masa berlaku obat terpantau aman!
                    </li>
                @endforelse
                @if($totalAlerts > 8)
                    <li class="text-center py-2 bg-light" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                        <a href="/transaksi/kadaluarsa" class="text-decoration-none text-primary" style="font-size: 12px; font-weight: 600;">Lihat Semua Notifikasi ({{ $totalAlerts }})</a>
                    </li>
                @endif
            </ul>
        </div>

        <!-- PROFILE DIRECT LINK -->
        <a href="/profile" class="d-flex align-items-center justify-content-center shadow-sm rounded-circle" style="width: 40px; height: 40px; overflow: hidden; border: 2px solid #3b82f6; transition: all 0.2s;">
            <img src="{{ auth()->user()->photo 
                ? asset('storage/' . auth()->user()->photo) 
                : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}"
                 class="w-100 h-100"
                 style="object-fit:cover;"
                 title="Lihat Profil">
        </a>

    </div>

</div>

    @yield('content')

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script src="{{ asset('js/app_layout.js') }}"></script>
<!-- Lucide Icons -->
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>
@stack('scripts')

@if(session('success'))
<script>
    Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true
    }).fire({
        icon: 'success',
        title: '{{ session('success') }}'
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true
    }).fire({
        icon: 'error',
        title: '{{ session('error') }}'
    });
</script>
@endif
</body>
</html>