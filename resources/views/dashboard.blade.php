@extends('layouts.app')

@section('content')

<!-- HEADER -->
<div class="relative overflow-hidden bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl shadow-lg shadow-blue-500/30 p-8 mb-8">
    <!-- Decorative Elements -->
    <div class="absolute top-0 right-0 -mr-16 -mt-16 w-48 h-48 rounded-full bg-white opacity-10"></div>
    <div class="absolute bottom-0 left-0 -ml-12 -mb-12 w-32 h-32 rounded-full bg-white opacity-10"></div>
    
    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between">
        <div>
            <h3 class="text-3xl font-extrabold text-white mb-2">
                Selamat datang kembali, <span class="text-blue-100">{{ auth()->user()->name }}</span> 👋
            </h3>
            <p class="text-blue-50 text-base font-medium opacity-90">
                Pantau pergerakan stok dan kelola Apotek Templek Sehat dengan mudah hari ini.
            </p>
        </div>
        <div class="hidden md:flex items-center space-x-3 bg-white/20 backdrop-blur-md px-5 py-3 rounded-xl border border-white/20 mt-4 md:mt-0">
            <i data-lucide="calendar-clock" class="text-white w-5 h-5 stroke-[2.5]"></i>
            <span class="text-white font-semibold">{{ \Carbon\Carbon::now()->translatedFormat('l, d M Y') }}</span>
        </div>
    </div>
</div>

<!-- CARD UTAMA (PREMIUM CARDS) -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">

    <!-- TOTAL BARANG -->
    <div class="relative overflow-hidden bg-gradient-to-br from-blue-600 to-blue-400 rounded-2xl shadow-xl shadow-blue-500/30 p-8 group">
        <!-- Decorative Rings -->
        <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white opacity-10 transition-transform duration-500 group-hover:scale-150"></div>
        <div class="absolute bottom-0 left-0 -ml-8 -mb-8 w-24 h-24 rounded-full bg-white opacity-10 transition-transform duration-500 group-hover:scale-150"></div>
        
        <div class="relative z-10 flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-xs font-bold uppercase tracking-widest mb-2">Data Barang</p>
                <h4 class="text-white text-5xl font-extrabold">{{ $totalBarang }} <span class="text-blue-200 text-lg font-semibold">Item</span></h4>
            </div>
            <div class="w-16 h-16 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-white border border-white/30 shadow-inner group-hover:rotate-12 transition-transform duration-300">
                <i data-lucide="package" class="w-8 h-8 stroke-[2.5]"></i>
            </div>
        </div>
    </div>

    <!-- BARANG MASUK -->
    <div class="relative overflow-hidden bg-gradient-to-br from-rose-500 to-red-500 rounded-2xl shadow-xl shadow-red-500/30 p-8 group">
        <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white opacity-10 transition-transform duration-500 group-hover:scale-150"></div>
        <div class="absolute bottom-0 left-0 -ml-8 -mb-8 w-24 h-24 rounded-full bg-white opacity-10 transition-transform duration-500 group-hover:scale-150"></div>
        
        <div class="relative z-10 flex items-center justify-between">
            <div>
                <p class="text-red-100 text-xs font-bold uppercase tracking-widest mb-2">Barang Masuk</p>
                <h4 class="text-white text-5xl font-extrabold">{{ $barangMasuk }} <span class="text-red-200 text-lg font-semibold">Item</span></h4>
            </div>
            <div class="w-16 h-16 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-white border border-white/30 shadow-inner group-hover:-translate-y-1 transition-transform duration-300">
                <i data-lucide="inbox" class="w-8 h-8 stroke-[2.5]"></i>
            </div>
        </div>
    </div>

    <!-- BARANG KELUAR -->
    <div class="relative overflow-hidden bg-gradient-to-br from-amber-500 to-orange-500 rounded-2xl shadow-xl shadow-orange-500/30 p-8 group">
        <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white opacity-10 transition-transform duration-500 group-hover:scale-150"></div>
        <div class="absolute bottom-0 left-0 -ml-8 -mb-8 w-24 h-24 rounded-full bg-white opacity-10 transition-transform duration-500 group-hover:scale-150"></div>
        
        <div class="relative z-10 flex items-center justify-between">
            <div>
                <p class="text-orange-100 text-xs font-bold uppercase tracking-widest mb-2">Barang Keluar</p>
                <h4 class="text-white text-5xl font-extrabold">{{ $barangKeluar }} <span class="text-orange-200 text-lg font-semibold">Item</span></h4>
            </div>
            <div class="w-16 h-16 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-white border border-white/30 shadow-inner group-hover:translate-x-1 transition-transform duration-300">
                <i data-lucide="send" class="w-8 h-8 stroke-[2.5]"></i>
            </div>
        </div>
    </div>

</div>

<!-- CARD KECIL (ELEGANT WIDGETS) -->
<h4 class="text-xl font-bold text-slate-800 mb-4 px-1">Rincian Master Data</h4>
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 mb-10">

    <a href="/kategori" class="text-decoration-none bg-white rounded-xl p-6 border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group flex items-center justify-between">
        <div>
            <p class="text-slate-500 text-[13px] font-bold mb-1 uppercase tracking-wider">Kategori</p>
            <h4 class="text-2xl font-extrabold text-slate-800">{{ $kategori }} <span class="text-sm font-semibold text-slate-400">Item</span></h4>
        </div>
        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center text-blue-600 group-hover:scale-110 group-hover:shadow-lg transition-all duration-300 border border-blue-100">
            <i data-lucide="layout-grid" class="w-7 h-7 stroke-[2.5]"></i>
        </div>
    </a>

    <a href="/jenis" class="text-decoration-none bg-white rounded-xl p-6 border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group flex items-center justify-between">
        <div>
            <p class="text-slate-500 text-[13px] font-bold mb-1 uppercase tracking-wider">Jenis</p>
            <h4 class="text-2xl font-extrabold text-slate-800">{{ $jenis }} <span class="text-sm font-semibold text-slate-400">Item</span></h4>
        </div>
        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-purple-50 to-purple-100 flex items-center justify-center text-purple-600 group-hover:scale-110 group-hover:shadow-lg transition-all duration-300 border border-purple-100">
            <i data-lucide="tags" class="w-7 h-7 stroke-[2.5]"></i>
        </div>
    </a>

    <a href="/satuan" class="text-decoration-none bg-white rounded-xl p-6 border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group flex items-center justify-between">
        <div>
            <p class="text-slate-500 text-[13px] font-bold mb-1 uppercase tracking-wider">Satuan</p>
            <h4 class="text-2xl font-extrabold text-slate-800">{{ $satuan }} <span class="text-sm font-semibold text-slate-400">Item</span></h4>
        </div>
        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center text-emerald-600 group-hover:scale-110 group-hover:shadow-lg transition-all duration-300 border border-emerald-100">
            <i data-lucide="ruler" class="w-7 h-7 stroke-[2.5]"></i>
        </div>
    </a>

    <a href="/supplier" class="text-decoration-none bg-white rounded-xl p-6 border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group flex items-center justify-between">
        <div>
            <p class="text-slate-500 text-[13px] font-bold mb-1 uppercase tracking-wider">Data User</p>
            <h4 class="text-2xl font-extrabold text-slate-800">{{ $totalSupplier }} <span class="text-sm font-semibold text-slate-400">Item</span></h4>
        </div>
        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-rose-50 to-rose-100 flex items-center justify-center text-rose-600 group-hover:scale-110 group-hover:shadow-lg transition-all duration-300 border border-rose-100">
            <i data-lucide="users" class="w-7 h-7 stroke-[2.5]"></i>
        </div>
    </a>

</div>

<!-- GRAFIK + KADALUARSA -->
<div class="row mb-4">

    <!-- GRAFIK -->
    <div class="col-md-6 mb-3">

        <div class="card p-4 shadow-sm border-0 h-100" style="border-radius: 12px;">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h6 class="font-weight-bold mb-0 text-dark" style="font-weight: 700;">Pergerakan Stok Bulanan</h6>
                <div class="d-flex" style="font-size: 12px;">
                    <div class="d-flex align-items-center me-3">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background-color: #f1556c; display: inline-block; margin-right: 5px;"></span> Masuk
                    </div>
                    <div class="d-flex align-items-center">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background-color: #f7b84b; display: inline-block; margin-right: 5px;"></span> Keluar
                    </div>
                </div>
            </div>

            <div style="position: relative; height: 250px; width: 100%;">
                <canvas id="penjualanChart" 
                        data-bulan='@json($bulan)'
                        data-masuk='@json($dataMasuk)' 
                        data-keluar='@json($dataKeluar)'></canvas>
            </div>

        </div>

    </div>

    <!-- KADALUARSA -->
    <div class="col-md-6 mb-3">

        <div class="card p-4 shadow-sm border-0 h-100" style="border-radius: 12px;">

            <h6 class="font-weight-bold mb-4 text-dark" style="font-weight: 700;">Peringatan Barang Kadaluarsa</h6>

            <div class="table-responsive">
                <table class="table table-borderless table-striped mt-2 align-middle">
                    <thead class="table-custom-head">
                        <tr>
                            <th>Nama Barang</th>
                            <th>Kode Barang</th>
                            <th>Tgl Expired</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kadaluarsa as $item)
                        <tr>
                            <td style="font-size: 14px;">{{ $item->nama }}</td>
                            <td style="font-size: 14px;">{{ $item->kode }}</td>
                            <td style="font-size: 14px;">
                                @php
                                    $sekarang = \Carbon\Carbon::now()->startOfDay();
                                    $tgl_kadaluarsa = \Carbon\Carbon::parse($item->tgl_kadaluarsa)->startOfDay();
                                    
                                    if ($tgl_kadaluarsa->isPast()) {
                                        $sisa_waktu = 'Kadaluarsa';
                                        $badge_color = '#fee2e2';
                                        $text_color = '#dc2626';
                                    } elseif ($tgl_kadaluarsa->isToday()) {
                                        $sisa_waktu = 'Hari ini';
                                        $badge_color = '#fee2e2';
                                        $text_color = '#dc2626';
                                    } else {
                                        $diff = $sekarang->diffInDays($tgl_kadaluarsa);
                                        $sisa_waktu = $diff . ' Hari';
                                        $badge_color = $diff <= 90 ? '#fef3c7' : '#e0f2fe';
                                        $text_color = $diff <= 90 ? '#d97706' : '#0284c7';
                                    }
                                @endphp
                                <span style="background-color: {{ $badge_color }}; color: {{ $text_color }}; padding: 3px 8px; border-radius: 6px; font-weight: 600; font-size: 12px;">
                                    {{ $sisa_waktu }}
                                </span>
                                <div style="font-size: 11px; color: #94a3b8; margin-top: 2px;">{{ $tgl_kadaluarsa->format('d/m/y') }}</div>
                            </td>
                            <td class="text-center">
                                <a href="/transaksi/kadaluarsa" class="btn btn-sm text-white" style="border-radius: 6px; font-size: 12px; padding: 4px 10px; background-color: #3b82f6; border: none;">Detail</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted" style="font-size: 14px;">
                                Tidak ada barang kadaluarsa
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </div>

</div>

<!-- DATA STOCK BARANG -->
<div class="row">
    <div class="col-12">
        <div class="card p-4 shadow-sm border-0" style="border-radius: 12px;">
            
            <h6 class="font-weight-bold mb-4 text-dark" style="font-weight: 700;">Data Stock Barang</h6>

            <div class="table-responsive">
                <table class="table table-borderless table-striped mt-2 align-middle">
                    <thead class="table-custom-head">
                        <tr>
                            <th>Nama Barang</th>
                            <th>Kode Barang</th>
                            <th>Jenis Barang</th>
                            <th>Satuan Barang</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stockBarang as $stock)
                        <tr>
                            <td style="font-size: 14px;">{{ $stock->nama }}</td>
                            <td style="font-size: 14px;">{{ $stock->kode }}</td>
                            <td style="font-size: 14px;">{{ $stock->jenis ? $stock->jenis->nama : '-' }}</td>
                            <td style="font-size: 14px;">{{ $stock->stok }} {{ $stock->satuan ? $stock->satuan->nama : '-' }}</td>
                            <td class="text-center">
                                <a href="/obat" class="btn btn-sm btn-success text-white" style="border-radius: 6px; font-size: 12px; padding: 4px 10px; background-color: #1abc9c; border: none;">Lihat</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted" style="font-size: 14px;">
                                Tidak ada data stock barang
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="{{ asset('js/dashboard.js') }}?v={{ time() }}"></script>
@endpush

@endsection