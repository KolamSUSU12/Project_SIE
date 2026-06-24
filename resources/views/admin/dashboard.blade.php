@extends('layouts.app')

@section('menuAdminDashboard', 'active')
@section('menuKeuangan', 'active')

@php
    $title = 'Dashboard Admin';
@endphp

@section('content')
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1><i class="fas fa-tachometer-alt mr-2"></i> {{ $title }}</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item active"><i class="fas fa-tachometer-alt mr-1"></i> Dashboard Admin</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card card-success">
            <div class="card-header">
              <h3 class="card-title">Ringkasan Operasional</h3>
            </div>
            <div class="card-body">
              <p>Halo {{ auth()->user()?->nama ?? 'Admin' }}, ini adalah ringkasan utama untuk memonitor performa keuangan dan operasional Anda.</p>
              <p class="mb-0">Gunakan tombol shortcut untuk langsung membuka invoice, pembayaran.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-lg-3 col-6">
          <div class="small-box bg-info">
            <div class="inner">
              <h3>{{ number_format($totalTrip) }}</h3>
              <p>Total Trip</p>
            </div>
            <div class="icon"><i class="fas fa-car-side"></i></div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-warning">
            <div class="inner">
              <h3>{{ number_format($totalInvoice) }}</h3>
              <p>Total Invoice</p>
            </div>
            <div class="icon"><i class="fas fa-file-invoice"></i></div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-success">
            <div class="inner">
              <h3>{{ number_format($totalPembayaran) }}</h3>
              <p>Total Pembayaran</p>
            </div>
            <div class="icon"><i class="fas fa-coins"></i></div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-danger">
            <div class="inner">
              <h3>{{ number_format($totalSupir) }}</h3>
              <p>Supir Terdaftar</p>
            </div>
            <div class="icon"><i class="fas fa-id-card"></i></div>
          </div>
        </div>
      </div>

      <div class="row mt-3">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Quick Action</h3>
            </div>
            <div class="card-body">
              <a href="{{ route('admin.invoice.index') }}" class="btn btn-lg btn-primary mr-2 mb-2">
                <i class="fas fa-file-invoice mr-2"></i> Invoice
              </a>
              <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-lg btn-success mr-2 mb-2">
                <i class="fas fa-coins mr-2"></i> Pembayaran
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-lg-3 col-md-6">
          <div class="info-box bg-light">
            <span class="info-box-icon bg-primary"><i class="fas fa-wallet"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Biaya Operasional</span>
              <span class="info-box-number">{{ number_format($totalBiayaOperasional, 0, ',', '.') }}</span>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="info-box bg-light">
            <span class="info-box-icon bg-success"><i class="fas fa-user-tie"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Gaji Supir</span>
              <span class="info-box-number">{{ number_format($totalGajiSupir, 0, ',', '.') }}</span>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="info-box bg-light">
            <span class="info-box-icon bg-warning"><i class="fas fa-balance-scale"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Total Biaya</span>
              <span class="info-box-number">{{ number_format($totalBiaya, 0, ',', '.') }}</span>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="info-box bg-light">
            <span class="info-box-icon bg-danger"><i class="fas fa-exclamation-triangle"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Invoice Outstanding</span>
              <span class="info-box-number">{{ number_format($outstandingInvoiceCount) }} / Rp {{ number_format($outstandingInvoiceTotal, 0, ',', '.') }}</span>
            </div>
          </div>
        </div>
      </div>

      <div class="row mt-4">
        <div class="col-lg-4 col-md-12">
          <div class="card card-outline card-info">
            <div class="card-header">
              <h3 class="card-title">5 Invoice Terbaru</h3>
            </div>
            <div class="card-body p-0">
              <ul class="nav nav-pills flex-column">
                @forelse($latestInvoices as $invoice)
                  <li class="nav-item px-3 py-2 border-bottom">
                    <strong>{{ $invoice->kode_transaksi }}</strong><br>
                    <small>{{ $invoice->tanggal_invoice?->format('d M Y') ?? '-' }} · Rp {{ number_format($invoice->total_tagihan, 0, ',', '.') }}</small>
                  </li>
                @empty
                  <li class="nav-item px-3 py-2">Belum ada invoice terbaru.</li>
                @endforelse
              </ul>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-12">
          <div class="card card-outline card-success">
            <div class="card-header">
              <h3 class="card-title">5 Pembayaran Terbaru</h3>
            </div>
            <div class="card-body p-0">
              <ul class="nav nav-pills flex-column">
                @forelse($latestPayments as $payment)
                  <li class="nav-item px-3 py-2 border-bottom">
                    <strong>Rp {{ number_format($payment->jumlah_bayar, 0, ',', '.') }}</strong><br>
                    <small>{{ $payment->tanggal_bayar?->format('d M Y') ?? '-' }} · {{ $payment->metode_bayar ?? 'Metode tidak diketahui' }}</small>
                  </li>
                @empty
                  <li class="nav-item px-3 py-2">Belum ada pembayaran terbaru.</li>
                @endforelse
              </ul>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-12">
          <div class="card card-outline card-warning">
            <div class="card-header">
              <h3 class="card-title">5 Biaya Operasional Terbaru</h3>
            </div>
            <div class="card-body p-0">
              <ul class="nav nav-pills flex-column">
                @forelse($latestOperasional as $biaya)
                  <li class="nav-item px-3 py-2 border-bottom">
                    <strong>{{ $biaya->jenis_biaya }}</strong><br>
                    <small>{{ $biaya->tanggal?->format('d M Y') ?? '-' }} · Rp {{ number_format($biaya->nominal, 0, ',', '.') }}</small>
                  </li>
                @empty
                  <li class="nav-item px-3 py-2">Belum ada biaya operasional terbaru.</li>
                @endforelse
              </ul>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-xl-6 col-md-12">
          <div class="card card-outline card-secondary">
            <div class="card-header">
              <h3 class="card-title">Catatan</h3>
            </div>
            <div class="card-body">
              <p>Pastikan invoice dan pembayaran terkelola dengan baik agar cashflow tetap sehat.</p>
              <p class="mb-0">Gunakan menu di atas untuk langsung membuka halaman yang paling sering digunakan.</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
</div>
@endsection
