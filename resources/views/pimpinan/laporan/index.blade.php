@extends('layouts.app')

@php
    $title = 'Laporan';
@endphp

@section('content')
@section('menuPimpinanLaporan', 'active')

<style>
  /* Screen styling */
  .report-settings-card {
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
  }
  
  /* Print preview wrapper on screen */
  .print-preview-card {
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    margin-top: 20px;
  }
  .print-preview-container {
    background: #ffffff;
    padding: 1.5cm;
    border: 1px solid #dee2e6;
    margin: 15px auto;
    max-width: 100%;
    overflow-x: auto;
    font-family: 'Times New Roman', Times, serif;
    color: #000000 !important;
  }

  /* Berita Acara layout styling */
  .berita-acara-header {
    display: flex;
    align-items: center;
    border-bottom: 3px double #000000;
    padding-bottom: 12px;
    margin-bottom: 18px;
  }
  .berita-acara-logo-container {
    width: 80px;
    height: 80px;
    margin-right: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .berita-acara-logo {
    width: 75px;
    height: 75px;
  }
  .berita-acara-title-container {
    flex-grow: 1;
    text-align: center;
    padding-right: 80px; /* Balance logo spacing to center title */
  }
  .berita-acara-title-container h2 {
    font-size: 19px;
    font-weight: 800;
    margin: 0 0 4px 0;
    color: #000000 !important;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .berita-acara-title-container h3 {
    font-size: 14px;
    font-weight: 700;
    margin: 0 0 4px 0;
    color: #000000 !important;
    text-transform: uppercase;
    text-decoration: underline;
  }
  .berita-acara-title-container p {
    font-size: 11px;
    margin: 0;
    color: #000000 !important;
    text-transform: uppercase;
    font-weight: 700;
  }

  .berita-acara-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 15px;
    font-size: 10px;
    color: #000000 !important;
  }
  .berita-acara-table th, .berita-acara-table td {
    border: 1px solid #000000 !important;
    padding: 4px 5px;
    text-align: center;
    vertical-align: middle;
  }
  .berita-acara-table th {
    background-color: #ffff00 !important; /* Yellow background header */
    font-weight: bold;
    color: #000000 !important;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
  }
  .berita-acara-table td.text-left {
    text-align: left;
  }
  .berita-acara-table td.text-right {
    text-align: right;
  }
  .berita-acara-table tr.subtotal-row td {
    font-weight: bold;
    background-color: #ffff00 !important;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
    color: #000000 !important;
  }
  .berita-acara-table tr.total-row td {
    font-weight: bold;
    color: #000000 !important;
  }
  
  .terbilang-box {
    border: 1.5px solid #000000;
    padding: 6px 10px;
    display: inline-block;
    width: 280px;
    font-size: 11px;
    line-height: 1.3;
    color: #000000 !important;
  }
  
  .signatures-container {
    width: 100%;
    margin-top: 25px;
    font-size: 11px;
    color: #000000 !important;
    clear: both;
  }
  .signature-col {
    width: 50%;
    float: left;
    text-align: center;
  }
  .signature-space {
    height: 60px;
    position: relative;
  }
  .signature-name {
    font-weight: bold;
    text-decoration: underline;
  }
  
  .report-filter-form {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    align-items: center;
  }

  .report-filter-form .input-group {
    min-width: 170px;
  }

  .report-filter-form .input-group-prepend .input-group-text {
    white-space: nowrap;
  }

  .report-filter-form .btn {
    white-space: nowrap;
  }

  .print-only-section {
    display: none;
  }
  .print-only-report-summary {
    display: none;
  }

  /* Printing style rules */
  @media print {
    @page {
      size: A4 portrait;
      margin: 1cm;
    }
    
    /* Hide all web components */
    .content-header,
    .main-sidebar,
    .main-header,
    .main-footer,
    .d-print-none,
    .card,
    .content-wrapper {
      display: none !important;
    }

    body {
      background-color: #ffffff !important;
      color: #000000 !important;
      margin: 0;
      padding: 0;
    }

    .print-only-section {
      display: block !important;
      width: 100% !important;
      padding: 1cm !important;
      box-sizing: border-box;
      font-family: 'Times New Roman', Times, serif;
      color: #000000 !important;
    }

    .print-only-report-summary {
      display: block !important;
    }

    .berita-acara-table,
    .berita-acara-table tr,
    .berita-acara-table td,
    .berita-acara-table th {
      break-inside: avoid;
      page-break-inside: avoid;
    }

    .berita-acara-table th,
    .berita-acara-table td {
      padding: 5px !important;
    }
  }
</style>

<div class="content-wrapper">
  <!-- Content Header -->
  <section class="content-header d-print-none">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>
            <i class="fas fa-file mr-2"></i> {{ $title }}
          </h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item active">
              <i class="fas fa-file mr-1"></i> {{ $title }}
            </li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <!-- 2. Laporan Otomatis -->
    <div class="card card-outline card-secondary">
      <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
        <h3 class="card-title mb-2 mb-sm-0">
          <i class="fas fa-table mr-2"></i> Data Laporan Otomatis
        </h3>
        <div class="card-tools d-flex align-items-center gap-2">
          <form method="GET" action="{{ route('pimpinan.laporan.index') }}" class="report-filter-form">
            @php
              $currentYear = (int) date('Y');
              $startYear = max(2020, $currentYear - 5);
              $endYear = $currentYear + 1;
            @endphp
            <div class="input-group input-group-sm">
              <input
                type="search"
                name="search"
                class="form-control"
                placeholder="Cari transaksi, supir, rute..."
                value="{{ old('search', $search ?? '') }}"
              />
            </div>
            <div class="input-group input-group-sm">
              <div class="input-group-prepend"><span class="input-group-text">Bulan</span></div>
              <select name="bulan" class="form-control">
                @foreach(range(1, 12) as $monthItem)
                  <option value="{{ $monthItem }}" @selected((int) $bulan === $monthItem)>{{ App\Models\GajiSupir::namaBulan($monthItem) }}</option>
                @endforeach
              </select>
            </div>
            <div class="input-group input-group-sm">
              <div class="input-group-prepend"><span class="input-group-text">Tahun</span></div>
              <select name="tahun" class="form-control">
                @foreach(range($startYear, $endYear) as $yearItem)
                  <option value="{{ $yearItem }}" @selected((int) $tahun === $yearItem)>{{ $yearItem }}</option>
                @endforeach
              </select>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
          </form>
          <a href="{{ route('pimpinan.laporan.pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn btn-success btn-sm d-print-none" target="_blank">
            <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
          </a>
        </div>
      </div>
      <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped mb-0">
          <thead>
            <tr>
              <th>Kode Transaksi</th>
              <th>Tujuan</th>
              <th>Tonase Muat</th>
              <th>Tonase Bongkar</th>
              <th>Susut</th>
              <th>Tanggal Mulai</th>
              <th>Tanggal Selesai</th>
              <th>Ongkos Angkut</th>
              <th>Gaji Supir</th>
            </tr>
          </thead>
          <tbody>
            @php
              $totalTonaseMuat = 0;
              $totalTonaseBongkar = 0;
              $totalSusut = 0;
              $totalOngkosAngkut = 0;
              $totalGajiSupir = 0;
            @endphp
            @forelse($reportRows as $index => $row)
              @php
                $muatan = $row->muatan;
                $tujuan = $muatan?->rute ?? $row->trip?->tarif?->rute ?? '-';
                $tujuan = str_replace('?', '->', trim($tujuan));
                if ($tujuan === '' || $tujuan === '->') {
                    $tujuan = '->';
                }
                $gajiSupir = $gajiSupirByDriver[$row->trip?->id_supir ?? null] ?? $row->trip?->biaya_trip ?? 0;
                $totalTonaseMuat += $muatan?->tonase_muat ?? 0;
                $totalTonaseBongkar += $muatan?->tonase_bongkar ?? 0;
                $totalSusut += $muatan?->susut ?? 0;
                $totalOngkosAngkut += $muatan?->ongkos_angkut ?? 0;
                $totalGajiSupir += $gajiSupir;
              @endphp
              <tr>
                <td>{{ $row->kode_transaksi }}</td>
                <td>{{ $tujuan }}</td>
                <td class="text-right">{{ $muatan?->tonase_muat ? number_format($muatan->tonase_muat, 0, ',', '.') : '-' }}</td>
                <td class="text-right">{{ $muatan?->tonase_bongkar ? number_format($muatan->tonase_bongkar, 0, ',', '.') : '-' }}</td>
                <td class="text-right">{{ $muatan?->susut ? number_format($muatan->susut, 0, ',', '.') : '-' }}</td>
                <td>{{ $row->trip?->tanggal_mulai?->format('d/m/Y') ?? '-' }}</td>
                <td>{{ $row->trip?->tanggal_selesai?->format('d/m/Y') ?? '-' }}</td>
                <td class="text-right">{{ $muatan?->ongkos_angkut ? 'Rp '.number_format($muatan->ongkos_angkut, 0, ',', '.') : '-' }}</td>
                <td class="text-right">{{ $gajiSupir ? 'Rp '.number_format($gajiSupir, 0, ',', '.') : '-' }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="10" class="text-center">Belum ada data laporan otomatis pada periode ini.</td>
              </tr>
            @endforelse
          </tbody>
          @if($reportRows->isNotEmpty())
            <tfoot>
              <tr class="font-weight-bold bg-light">
                <td colspan="2" class="text-right">Total</td>
                <td class="text-right">{{ number_format($totalTonaseMuat, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($totalTonaseBongkar, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($totalSusut, 0, ',', '.') }}</td>
                <td colspan="2"></td>
                <td class="text-right">Rp {{ number_format($totalOngkosAngkut, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($totalGajiSupir, 0, ',', '.') }}</td>
              </tr>
            </tfoot>
          @endif
        </table>
        <div class="p-3">
          {{ $reportRows->links('pagination::bootstrap-4') }}
        </div>
      </div>
    </div>


  </section>
</div>

<!-- 4. Printable Container (Visible Only when Printing) -->
<div class="print-only-section">
  @include('pimpinan.laporan.berita_acara_content')
</div>
@endsection
